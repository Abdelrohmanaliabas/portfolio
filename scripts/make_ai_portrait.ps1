param(
    [Parameter(Mandatory = $true)]
    [string] $Input,

    [Parameter(Mandatory = $true)]
    [string] $Output,

    [int] $Size = 640
)

Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'

function Multiply-Matrix5 {
    param(
        [Parameter(Mandatory = $true)][double[][]] $A,
        [Parameter(Mandatory = $true)][double[][]] $B
    )

    $result = @()
    for ($r = 0; $r -lt 5; $r++) {
        $row = @()
        for ($c = 0; $c -lt 5; $c++) {
            $sum = 0.0
            for ($k = 0; $k -lt 5; $k++) {
                $sum += $A[$r][$k] * $B[$k][$c]
            }
            $row += $sum
        }
        $result += ,$row
    }
    return ,$result
}

function New-ColorMatrixFromRows {
    param([Parameter(Mandatory = $true)][double[][]] $Rows)

    $m = New-Object 'System.Drawing.Imaging.ColorMatrix'
    $m.Matrix00 = [single]$Rows[0][0]; $m.Matrix01 = [single]$Rows[0][1]; $m.Matrix02 = [single]$Rows[0][2]; $m.Matrix03 = [single]$Rows[0][3]; $m.Matrix04 = [single]$Rows[0][4]
    $m.Matrix10 = [single]$Rows[1][0]; $m.Matrix11 = [single]$Rows[1][1]; $m.Matrix12 = [single]$Rows[1][2]; $m.Matrix13 = [single]$Rows[1][3]; $m.Matrix14 = [single]$Rows[1][4]
    $m.Matrix20 = [single]$Rows[2][0]; $m.Matrix21 = [single]$Rows[2][1]; $m.Matrix22 = [single]$Rows[2][2]; $m.Matrix23 = [single]$Rows[2][3]; $m.Matrix24 = [single]$Rows[2][4]
    $m.Matrix30 = [single]$Rows[3][0]; $m.Matrix31 = [single]$Rows[3][1]; $m.Matrix32 = [single]$Rows[3][2]; $m.Matrix33 = [single]$Rows[3][3]; $m.Matrix34 = [single]$Rows[3][4]
    $m.Matrix40 = [single]$Rows[4][0]; $m.Matrix41 = [single]$Rows[4][1]; $m.Matrix42 = [single]$Rows[4][2]; $m.Matrix43 = [single]$Rows[4][3]; $m.Matrix44 = [single]$Rows[4][4]
    return $m
}

Add-Type -AssemblyName System.Drawing

$inputPath = (Resolve-Path $Input).Path
$outputFull = Join-Path (Resolve-Path (Split-Path $Output -Parent -ErrorAction SilentlyContinue) -ErrorAction SilentlyContinue) (Split-Path $Output -Leaf)
if (-not $outputFull) {
    $outputFull = (Resolve-Path (Get-Location)).Path + '\' + $Output
}

New-Item -ItemType Directory -Force -Path (Split-Path $outputFull -Parent) | Out-Null

$source = $null
$cropped = $null
$resized = $null
$adjusted = $null
$g = $null
$g2 = $null

try {
    $source = [System.Drawing.Image]::FromFile($inputPath)

    $side = [Math]::Min($source.Width, $source.Height)
    $offsetX = [Math]::Floor(($source.Width - $side) / 2.0)
    $offsetY = [Math]::Floor(($source.Height - $side) / 3.2) # bias upward a bit for headroom
    if ($offsetY -lt 0) { $offsetY = 0 }
    if (($offsetY + $side) -gt $source.Height) { $offsetY = $source.Height - $side }

    $resized = New-Object System.Drawing.Bitmap $Size, $Size
    $g = [System.Drawing.Graphics]::FromImage($resized)
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
    $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
    $g.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality
    $g.CompositingQuality = [System.Drawing.Drawing2D.CompositingQuality]::HighQuality

    $srcRect = New-Object System.Drawing.Rectangle $offsetX, $offsetY, $side, $side
    $dstRect = New-Object System.Drawing.Rectangle 0, 0, $Size, $Size
    $g.DrawImage($source, $dstRect, $srcRect, [System.Drawing.GraphicsUnit]::Pixel)

    $contrast = 1.08
    $brightness = 0.02
    $saturation = 1.18
    $translate = 0.5 * (1.0 - $contrast) + $brightness

    $C = @(
        @($contrast, 0, 0, 0, 0),
        @(0, $contrast, 0, 0, 0),
        @(0, 0, $contrast, 0, 0),
        @(0, 0, 0, 1, 0),
        @($translate, $translate, $translate, 0, 1)
    )

    $lumaR = 0.3086; $lumaG = 0.6094; $lumaB = 0.0820
    $sr = (1.0 - $saturation) * $lumaR
    $sg = (1.0 - $saturation) * $lumaG
    $sb = (1.0 - $saturation) * $lumaB

    $S = @(
        @($sr + $saturation, $sg, $sb, 0, 0),
        @($sr, $sg + $saturation, $sb, 0, 0),
        @($sr, $sg, $sb + $saturation, 0, 0),
        @(0, 0, 0, 1, 0),
        @(0, 0, 0, 0, 1)
    )

    $M = Multiply-Matrix5 -A $C -B $S
    $colorMatrix = New-ColorMatrixFromRows -Rows $M

    $adjusted = New-Object System.Drawing.Bitmap $Size, $Size
    $g2 = [System.Drawing.Graphics]::FromImage($adjusted)
    $g2.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
    $g2.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
    $g2.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality
    $g2.CompositingQuality = [System.Drawing.Drawing2D.CompositingQuality]::HighQuality

    $attr = New-Object System.Drawing.Imaging.ImageAttributes
    $attr.SetColorMatrix($colorMatrix)
    $g2.DrawImage($resized, $dstRect, 0, 0, $Size, $Size, [System.Drawing.GraphicsUnit]::Pixel, $attr)

    $codec = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' } | Select-Object -First 1
    $encoder = [System.Drawing.Imaging.Encoder]::Quality
    $encParams = New-Object System.Drawing.Imaging.EncoderParameters 1
    $encParams.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter($encoder, 92L)

    if (Test-Path $outputFull) { Remove-Item -Force $outputFull }
    $adjusted.Save($outputFull, $codec, $encParams)

    Write-Host "Saved: $outputFull"
}
finally {
    if ($g2) { $g2.Dispose() }
    if ($g) { $g.Dispose() }
    if ($adjusted) { $adjusted.Dispose() }
    if ($resized) { $resized.Dispose() }
    if ($cropped) { $cropped.Dispose() }
    if ($source) { $source.Dispose() }
}


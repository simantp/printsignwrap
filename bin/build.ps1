# PowerShell script to minify styles and scripts for production on Windows

$baseDir = "C:\Users\siman\.gemini\antigravity\scratch\omnimark-homepage"

function Minify-Css ($inputPath, $outputPath) {
    if (Test-Path $inputPath) {
        $css = Get-Content -Raw $inputPath
        
        # Remove comments
        $css = $css -replace '/\*[\s\S]*?\*/', ''
        
        # Remove spaces around punctuation
        $css = $css -replace '\s*([\{\};,])\s*', '$1'
        $css = $css -replace ':\s+', ':'
        
        # Remove extra spaces, tabs, newlines
        $css = $css -replace '\s+', ' '
        $css = $css.Trim()
        
        Set-Content -Path $outputPath -Value $css -NoNewline
        Write-Host "Minified CSS: $(Split-Path $inputPath -Leaf) -> $(Split-Path $outputPath -Leaf) ($($css.Length) bytes)"
    } else {
        Write-Host "CSS File not found: $inputPath"
    }
}

function Minify-Js ($inputPath, $outputPath) {
    if (Test-Path $inputPath) {
        $js = Get-Content -Raw $inputPath
        
        # Remove comments
        $js = $js -replace '/\*[\s\S]*?\*/', ''
        
        # Remove single-line comments and empty lines
        $lines = $js -split "`n"
        $compressed = New-Object System.Collections.Generic.List[string]
        foreach ($line in $lines) {
            $trimmed = $line.Trim()
            if ($trimmed -like "//*" -or $trimmed -eq "") {
                continue
            }
            $compressed.Add($trimmed)
        }
        
        $jsCompressed = $compressed -join "`n"
        Set-Content -Path $outputPath -Value $jsCompressed -NoNewline
        Write-Host "Minified JS: $(Split-Path $inputPath -Leaf) -> $(Split-Path $outputPath -Leaf) ($($jsCompressed.Length) bytes)"
    } else {
        Write-Host "JS File not found: $inputPath"
    }
}

Write-Host "Starting asset compilation..."
Minify-Css "$baseDir\public\assets\css\style.css" "$baseDir\public\assets\css\style.min.css"
Minify-Css "$baseDir\public\assets\css\admin.css" "$baseDir\public\assets\css\admin.min.css"

Minify-Js "$baseDir\public\assets\js\app.js" "$baseDir\public\assets\js\app.min.js"
Minify-Js "$baseDir\public\assets\js\admin_products.js" "$baseDir\public\assets\js\admin_products.min.js"
Write-Host "Asset compilation completed successfully."

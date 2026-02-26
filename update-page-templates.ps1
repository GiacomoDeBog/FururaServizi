# Script per aggiornare i percorsi nei file delle page templates

# Percorsi da aggiornare
$replacements = @(
    @{
        OldPath = 'src/scss/'
        NewPath = 'assets/css/'
    },
    @{
        OldPath = 'src/js/'
        NewPath = 'assets/js/'
    },
    @{
        OldPath = 'src/img/'
        NewPath = 'assets/images/'
    },
    @{
        OldPath = 'href="index.html"'
        NewPath = 'href="' + (Resolve-Path -Path '..' -Relative) + '/index.php"'
    }
)

# Funzione per aggiornare i contenuti dei file
function Update-FilePaths {
    param (
        [string]$filePath
    )
    
    if (-not (Test-Path $filePath)) {
        Write-Host "File non trovato: $filePath" -ForegroundColor Yellow
        return
    }
    
    $content = Get-Content -Path $filePath -Raw
    $updated = $false
    
    foreach ($replacement in $replacements) {
        $oldPath = $replacement.OldPath
        $newPath = $replacement.NewPath
        
        if ($content -match [regex]::Escape($oldPath)) {
            $content = $content -replace [regex]::Escape($oldPath), $newPath
            $updated = $true
            Write-Host ("Aggiornato in {0}: {1} -> {2}" -f $filePath, $oldPath, $newPath)
        }
    }
    
    if ($updated) {
        Set-Content -Path $filePath -Value $content -NoNewline
        Write-Host "File aggiornato: $filePath" -ForegroundColor Green
    } else {
        Write-Host "Nessun aggiornamento necessario per: $filePath" -ForegroundColor Gray
    }
}

# Aggiorna tutti i file nelle page-templates
$templateFiles = Get-ChildItem -Path ".\page-templates\*.php" -File

foreach ($file in $templateFiles) {
    Write-Host ("`nElaborazione: {0}" -f $file.FullName) -ForegroundColor Cyan
    Update-FilePaths -filePath $file.FullName
}

# Aggiorna anche il file header.php se necessario
$headerFile = ".\header.php"
if (Test-Path $headerFile) {
    Write-Host ("`nElaborazione: {0}" -f $headerFile) -ForegroundColor Cyan
    Update-FilePaths -filePath $headerFile
}

Write-Host "`nAggiornamento dei percorsi completato!" -ForegroundColor Green

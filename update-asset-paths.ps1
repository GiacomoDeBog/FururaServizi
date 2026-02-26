# Script per aggiornare i percorsi delle risorse

# Funzione per sostituire il testo nei file
function Update-FileContent {
    param (
        [string]$filePath,
        [string]$oldText,
        [string]$newText
    )
    
    if (Test-Path $filePath) {
        $content = Get-Content -Path $filePath -Raw
        $newContent = $content -replace [regex]::Escape($oldText), $newText
        Set-Content -Path $filePath -Value $newContent -NoNewline
        Write-Host "Aggiornato: $filePath"
    }
}

# 1. Aggiorna i percorsi nei file PHP
$phpFiles = Get-ChildItem -Path . -Filter "*.php" -Recurse -File | Where-Object { $_.FullName -notlike '*node_modules*' -and $_.FullName -notlike '*vendor*' }

foreach ($file in $phpFiles) {
    # Aggiorna i percorsi dei file CSS
    Update-FileContent -filePath $file.FullName -oldText 'get_template_directory_uri() . "/src/scss/style.css"' -newText 'get_template_directory_uri() . "/assets/css/style.css"'
    
    # Aggiorna i percorsi delle immagini (esempio, aggiungi altri pattern se necessario)
    Update-FileContent -filePath $file.FullName -oldText 'src="images/' -newText 'src="' + (Resolve-Path -Path $file.Directory.FullName -Relative) + '/assets/images/'
}

# 2. Sposta i file nelle nuove posizioni
$sourceDirs = @(
    @{ Source = "src/scss"; Destination = "assets/css" },
    @{ Source = "src/js"; Destination = "assets/js" },
    @{ Source = "images"; Destination = "assets/images" }
)

foreach ($dir in $sourceDirs) {
    $source = $dir.Source
    $dest = $dir.Destination
    
    if (Test-Path $source) {
        if (-not (Test-Path $dest)) {
            New-Item -ItemType Directory -Path $dest -Force | Out-Null
        }
        
        Get-ChildItem -Path $source | ForEach-Object {
            $destPath = Join-Path $dest $_.Name
            Move-Item -Path $_.FullName -Destination $destPath -Force
            Write-Host "Spostato: $($_.FullName) -> $destPath"
        }
    }
}

# 3. Aggiorna il file functions.php per caricare correttamente gli asset
$functionsFile = "functions.php"
if (Test-Path $functionsFile) {
    $enqueueScripts = @"
// Caricamento degli stili
function theme_enqueue_styles() {
    // Stile principale
    wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/style.css', array(), '1.0.0');
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css');
    
    // Font personalizzati
    wp_enqueue_style('font-share', 'https://api.fontshare.com/v2/css?f[]=switzer@100,101,200,201,300,301,400,401,500,501,600,601,700,701,800,801,900,901,1,2&display=swap');
    
    // Fancybox
    wp_enqueue_style('fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css');
}
add_action('wp_enqueue_scripts', 'theme_enqueue_styles');

// Caricamento degli script
function theme_enqueue_scripts() {
    // jQuery (se necessario)
    wp_enqueue_script('jquery');
    
    // Script personalizzati
    wp_enqueue_script('main-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // Fancybox
    wp_enqueue_script('fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js', array('jquery'), '6.0', true);
}
add_action('wp_enqueue_scripts', 'theme_enqueue_scripts');
"@

    # Aggiungi le funzioni di caricamento degli asset al file functions.php
    Add-Content -Path $functionsFile -Value "`n$enqueueScripts"
    Write-Host "Aggiornato il file functions.php con le funzioni di caricamento degli asset"
}

Write-Host "Aggiornamento dei percorsi delle risorse completato!" -ForegroundColor Green

$ErrorActionPreference = 'Stop'

$repoRoot = Join-Path $PSScriptRoot '..' | Resolve-Path
$repoRoot = $repoRoot.Path

$publicRoot = Join-Path $repoRoot 'public'
$imagesRoot = Join-Path $publicRoot 'images'

if (-not (Test-Path -LiteralPath $imagesRoot)) {
  Write-Host "No public/images directory found."
  exit 0
}

function Normalize-RelPath([string]$p) {
  return ($p -replace '\\','/')
}

# Collect all public images
$imageFiles = Get-ChildItem -Path $imagesRoot -Recurse -File
$allAssets = @{}
foreach ($f in $imageFiles) {
  $rel = $f.FullName.Substring($publicRoot.Length).TrimStart('\','/')
  $rel = Normalize-RelPath $rel
  $allAssets[$rel] = $f.FullName
}

# Source files to scan for image references
$sourceFiles = @()
$sourceFiles += Get-ChildItem -Path (Join-Path $repoRoot 'resources\views') -Recurse -Include '*.blade.php' -File -ErrorAction SilentlyContinue
$sourceFiles += Get-ChildItem -Path (Join-Path $repoRoot 'resources\js') -Recurse -Include '*.js','*.ts','*.vue' -File -ErrorAction SilentlyContinue
$sourceFiles += Get-ChildItem -Path (Join-Path $repoRoot 'resources\css') -Recurse -Include '*.css','*.scss' -File -ErrorAction SilentlyContinue
$sourceFiles += Get-ChildItem -Path (Join-Path $repoRoot 'app') -Recurse -Include '*.php' -File -ErrorAction SilentlyContinue
$sourceFiles += Get-ChildItem -Path (Join-Path $repoRoot 'routes') -Recurse -Include '*.php' -File -ErrorAction SilentlyContinue

# Also scan built assets (JS/CSS) in case they contain /images/... paths
$buildRoot = Join-Path $publicRoot 'build'
if (Test-Path -LiteralPath $buildRoot) {
  $sourceFiles += Get-ChildItem -Path $buildRoot -Recurse -Include '*.css','*.js','*.json','*.html','*.map','*.txt' -File -ErrorAction SilentlyContinue
}

$used = New-Object System.Collections.Generic.HashSet[string]

# Match both /images/... and images/... and capture until a common image extension
$rx = [regex]::new('(?i)(?:^|[^A-Za-z0-9_\-])(?<full>/?images/(?<path>[A-Za-z0-9_\-./]+?\.(?:png|jpe?g|svg|webp|gif)))')

foreach ($sf in $sourceFiles) {
  try {
    $content = Get-Content -Raw -LiteralPath $sf.FullName
  } catch {
    continue
  }
  if ($null -eq $content) { continue }

  foreach ($m in $rx.Matches($content)) {
    $p = $m.Groups['full'].Value
    if ([string]::IsNullOrWhiteSpace($p)) { continue }
    $p = $p.Trim()
    if ($p.StartsWith('/')) { $p = $p.Substring(1) }
    $p = Normalize-RelPath $p
    $null = $used.Add($p)
  }
}

$unused = @()
foreach ($kv in $allAssets.GetEnumerator()) {
  $rel = $kv.Key
  $full = $kv.Value
  if (-not $used.Contains($rel)) {
    $unused += [pscustomobject]@{ rel = $rel; path = $full }
  }
}

$unused = $unused | Sort-Object rel

$reportPath = Join-Path $repoRoot 'unused-public-assets-report.txt'
$unused | ForEach-Object { "$($_.rel) => $($_.path)" } | Set-Content -Encoding UTF8 -Path $reportPath

Write-Host "TOTAL_PUBLIC_IMAGES=$($allAssets.Count)"
Write-Host "USED_IMAGE_REFERENCES=$($used.Count)"
Write-Host "UNUSED_PUBLIC_IMAGES=$($unused.Count)"
Write-Host "Report written: $reportPath"

if ($unused.Count -le 80) {
  $unused | Format-Table -AutoSize
} else {
  $unused | Select-Object -First 80 | Format-Table -AutoSize
  Write-Host "... (see report file for full list)"
}

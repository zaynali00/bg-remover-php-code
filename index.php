<?php
// Handle the image upload and API call
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $apiKey = 'FvE5oRFRbzrn8tph99mQo6AV';
    $imageData = file_get_contents($_FILES['image']['tmp_name']);
    
    $ch = curl_init('https://api.remove.bg/v1.0/removebg');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'image_file' => new CURLFile($_FILES['image']['tmp_name'], $_FILES['image']['type'], $_FILES['image']['name']),
            'size' => 'auto'
        ],
        CURLOPT_HTTPHEADER => ['X-Api-Key: ' . $apiKey],
    ]);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="removed-bg.png"');
        echo $result;
        exit;
    } else {
        $error = json_decode($result, true);
        $errorMsg = isset($error['errors'][0]['title']) ? $error['errors'][0]['title'] : 'Something went wrong. Please try again.';
        header('Content-Type: application/json');
        echo json_encode(['error' => $errorMsg]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BG Eraser — Remove Background Instantly | zanen.io</title>
<meta name="description" content="Remove image backgrounds instantly for free. No signup needed. Powered by AI.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg: #0a0a0f;
    --surface: #13131a;
    --surface2: #1c1c26;
    --border: rgba(255,255,255,0.07);
    --accent: #7c6dfa;
    --accent2: #fa6d9a;
    --text: #f0eff8;
    --muted: #7a798a;
    --success: #4ade80;
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    overflow-x: hidden;
  }

  /* Background grain + glow */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
      radial-gradient(ellipse 80% 50% at 20% -10%, rgba(124,109,250,0.15) 0%, transparent 60%),
      radial-gradient(ellipse 60% 40% at 80% 110%, rgba(250,109,154,0.10) 0%, transparent 60%);
    pointer-events: none;
    z-index: 0;
  }

  /* ---- NAV ---- */
  nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    padding: 0 2rem;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(10,10,15,0.8);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border);
  }

  .logo {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 1.1rem;
    letter-spacing: -0.02em;
    background: linear-gradient(90deg, var(--accent), var(--accent2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-decoration: none;
  }

  .nav-badge {
    font-size: 11px;
    font-weight: 500;
    padding: 4px 10px;
    border-radius: 20px;
    background: rgba(124,109,250,0.15);
    color: #a89ffc;
    border: 1px solid rgba(124,109,250,0.25);
  }

  /* ---- HERO ---- */
  .hero {
    position: relative;
    z-index: 1;
    padding: 140px 1.5rem 60px;
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
  }

  .hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 500;
    padding: 5px 12px;
    border-radius: 20px;
    background: rgba(74,222,128,0.1);
    color: var(--success);
    border: 1px solid rgba(74,222,128,0.2);
    margin-bottom: 1.5rem;
    letter-spacing: 0.04em;
  }

  .hero-tag::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--success);
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(0.8); }
  }

  h1 {
    font-family: 'Syne', sans-serif;
    font-size: clamp(2.4rem, 6vw, 3.8rem);
    font-weight: 800;
    line-height: 1.05;
    letter-spacing: -0.03em;
    margin-bottom: 1rem;
  }

  h1 span {
    background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .hero p {
    font-size: 1.05rem;
    color: var(--muted);
    line-height: 1.7;
    font-weight: 300;
    max-width: 480px;
    margin: 0 auto 2.5rem;
  }

  /* ---- UPLOAD CARD ---- */
  .card {
    position: relative;
    z-index: 1;
    max-width: 680px;
    margin: 0 auto 4rem;
    padding: 0 1.5rem;
  }

  .upload-box {
    background: var(--surface);
    border: 1.5px dashed rgba(124,109,250,0.3);
    border-radius: 20px;
    padding: 3rem 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.25s ease;
    position: relative;
    overflow: hidden;
  }

  .upload-box:hover, .upload-box.dragover {
    border-color: var(--accent);
    background: rgba(124,109,250,0.05);
    transform: translateY(-2px);
  }

  .upload-icon {
    width: 56px; height: 56px;
    margin: 0 auto 1rem;
    background: linear-gradient(135deg, rgba(124,109,250,0.2), rgba(250,109,154,0.2));
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
  }

  .upload-box h3 {
    font-family: 'Syne', sans-serif;
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 0.4rem;
  }

  .upload-box p {
    font-size: 0.85rem;
    color: var(--muted);
  }

  #fileInput { display: none; }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 500;
    padding: 12px 28px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
  }

  .btn-primary {
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: white;
    margin-top: 1.5rem;
  }

  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(124,109,250,0.35);
  }

  .btn-primary:active { transform: translateY(0); }

  .btn-outline {
    background: transparent;
    color: var(--text);
    border: 1px solid var(--border);
  }

  .btn-outline:hover { background: var(--surface2); }

  /* ---- PREVIEW ---- */
  #preview-section {
    display: none;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 1.5rem;
    margin-top: 1.5rem;
  }

  .preview-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
  }

  .preview-box {
    border-radius: 12px;
    overflow: hidden;
    position: relative;
  }

  .preview-label {
    font-size: 11px;
    font-weight: 500;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 6px;
  }

  .preview-img-wrap {
    border-radius: 10px;
    overflow: hidden;
    background: repeating-conic-gradient(#2a2a35 0% 25%, #1c1c26 0% 50%) 0 0 / 16px 16px;
    min-height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .preview-img-wrap img {
    max-width: 100%;
    max-height: 260px;
    object-fit: contain;
    display: block;
  }

  /* ---- LOADER ---- */
  #loader {
    display: none;
    text-align: center;
    padding: 2rem;
  }

  .spinner {
    width: 40px; height: 40px;
    border: 3px solid var(--surface2);
    border-top-color: var(--accent);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin: 0 auto 1rem;
  }

  @keyframes spin { to { transform: rotate(360deg); } }

  .loader-text {
    font-size: 0.9rem;
    color: var(--muted);
  }

  /* ---- ERROR ---- */
  #error-box {
    display: none;
    background: rgba(239,68,68,0.1);
    border: 1px solid rgba(239,68,68,0.2);
    border-radius: 12px;
    padding: 1rem 1.25rem;
    color: #fca5a5;
    font-size: 0.9rem;
    margin-top: 1rem;
    text-align: center;
  }

  /* ---- FEATURES ---- */
  .features {
    position: relative;
    z-index: 1;
    max-width: 680px;
    margin: 0 auto 5rem;
    padding: 0 1.5rem;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
  }

  .feature {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 1.25rem;
    text-align: center;
    transition: transform 0.2s;
  }

  .feature:hover { transform: translateY(-3px); }

  .feature-icon {
    font-size: 22px;
    margin-bottom: 0.6rem;
  }

  .feature h4 {
    font-family: 'Syne', sans-serif;
    font-size: 0.9rem;
    font-weight: 700;
    margin-bottom: 0.3rem;
  }

  .feature p {
    font-size: 0.78rem;
    color: var(--muted);
    line-height: 1.5;
  }

  /* ---- FOOTER ---- */
  footer {
    position: relative;
    z-index: 1;
    text-align: center;
    padding: 2rem;
    border-top: 1px solid var(--border);
    font-size: 0.8rem;
    color: var(--muted);
  }

  footer a { color: #a89ffc; text-decoration: none; }

  /* ---- AD PLACEHOLDER ---- */
  .ad-slot {
    max-width: 680px;
    margin: 0 auto 2rem;
    padding: 0 1.5rem;
  }

  .ad-placeholder {
    background: var(--surface);
    border: 1px dashed var(--border);
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
    font-size: 0.8rem;
    color: var(--muted);
  }

  @media (max-width: 500px) {
    .features { grid-template-columns: 1fr; }
    .preview-grid { grid-template-columns: 1fr; }
    h1 { font-size: 2rem; }
  }
</style>
</head>
<body>

<nav>
  <a href="https://zanen.io" class="logo">zanen.io</a>
  <span class="nav-badge">✦ Free Tool</span>
</nav>

<section class="hero">
  <div class="hero-tag">AI Powered — No signup needed</div>
  <h1>Remove Background<br><span>Instantly</span></h1>
  <p>Upload any photo and our AI removes the background in seconds. Free, fast, and no account required.</p>
</section>

<div class="card">
  <div class="upload-box" id="uploadBox" onclick="document.getElementById('fileInput').click()">
    <div class="upload-icon">🖼️</div>
    <h3>Drop your image here</h3>
    <p>Supports JPG, PNG, WebP — Max 10MB</p>
    <button class="btn btn-primary" type="button" onclick="event.stopPropagation(); document.getElementById('fileInput').click()">
      Choose Image
    </button>
  </div>

  <input type="file" id="fileInput" accept="image/jpeg,image/png,image/webp">

  <div id="loader">
    <div class="spinner"></div>
    <p class="loader-text">Removing background with AI...</p>
  </div>

  <div id="error-box"></div>

  <div id="preview-section">
    <div class="preview-grid">
      <div class="preview-box">
        <p class="preview-label">Original</p>
        <div class="preview-img-wrap">
          <img id="originalImg" src="" alt="Original">
        </div>
      </div>
      <div class="preview-box">
        <p class="preview-label">Background Removed</p>
        <div class="preview-img-wrap">
          <img id="resultImg" src="" alt="Result">
        </div>
      </div>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <a id="downloadBtn" class="btn btn-primary" download="removed-bg.png">⬇ Download PNG</a>
      <button class="btn btn-outline" onclick="resetTool()">Try Another Image</button>
    </div>
  </div>
</div>

<!-- Ad slot — replace with Google AdSense code later -->
<div class="ad-slot">
  <div class="ad-placeholder">
    📢 Ad Space — Add your Google AdSense code here to earn money
  </div>
</div>

<div class="features">
  <div class="feature">
    <div class="feature-icon">⚡</div>
    <h4>Instant results</h4>
    <p>Background removed in under 5 seconds</p>
  </div>
  <div class="feature">
    <div class="feature-icon">🆓</div>
    <h4>Free to use</h4>
    <p>No account or credit card needed</p>
  </div>
  <div class="feature">
    <div class="feature-icon">🔒</div>
    <h4>Private & secure</h4>
    <p>Images are never stored on our servers</p>
  </div>
</div>

<footer>
  <p>Made with ♥ by <a href="https://zanen.io">zanen.io</a> · Powered by Remove.bg AI</p>
</footer>

<script>
  const uploadBox = document.getElementById('uploadBox');
  const fileInput = document.getElementById('fileInput');
  const loader = document.getElementById('loader');
  const previewSection = document.getElementById('preview-section');
  const originalImg = document.getElementById('originalImg');
  const resultImg = document.getElementById('resultImg');
  const downloadBtn = document.getElementById('downloadBtn');
  const errorBox = document.getElementById('error-box');

  // Drag and drop
  uploadBox.addEventListener('dragover', e => { e.preventDefault(); uploadBox.classList.add('dragover'); });
  uploadBox.addEventListener('dragleave', () => uploadBox.classList.remove('dragover'));
  uploadBox.addEventListener('drop', e => {
    e.preventDefault();
    uploadBox.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file) processFile(file);
  });

  fileInput.addEventListener('change', () => {
    if (fileInput.files[0]) processFile(fileInput.files[0]);
  });

  function processFile(file) {
    if (!file.type.match('image.*')) {
      showError('Please upload an image file (JPG, PNG, or WebP).');
      return;
    }
    if (file.size > 10 * 1024 * 1024) {
      showError('Image is too large. Please use an image under 10MB.');
      return;
    }

    // Show original preview
    const reader = new FileReader();
    reader.onload = e => { originalImg.src = e.target.result; };
    reader.readAsDataURL(file);

    // Hide previous results
    previewSection.style.display = 'none';
    errorBox.style.display = 'none';
    uploadBox.style.display = 'none';
    loader.style.display = 'block';

    // Send to PHP
    const formData = new FormData();
    formData.append('image', file);

    fetch('', { method: 'POST', body: formData })
      .then(res => {
        const contentType = res.headers.get('Content-Type');
        if (contentType && contentType.includes('image')) {
          return res.blob().then(blob => ({ type: 'image', blob }));
        } else {
          return res.json().then(data => ({ type: 'error', data }));
        }
      })
      .then(result => {
        loader.style.display = 'none';
        if (result.type === 'image') {
          const url = URL.createObjectURL(result.blob);
          resultImg.src = url;
          downloadBtn.href = url;
          previewSection.style.display = 'block';
        } else {
          uploadBox.style.display = 'block';
          showError(result.data.error || 'Something went wrong. Please try again.');
        }
      })
      .catch(() => {
        loader.style.display = 'none';
        uploadBox.style.display = 'block';
        showError('Network error. Please check your connection and try again.');
      });
  }

  function showError(msg) {
    errorBox.textContent = '⚠ ' + msg;
    errorBox.style.display = 'block';
  }

  function resetTool() {
    previewSection.style.display = 'none';
    errorBox.style.display = 'none';
    uploadBox.style.display = 'block';
    fileInput.value = '';
    originalImg.src = '';
    resultImg.src = '';
  }
</script>
</body>
</html>

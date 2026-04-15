<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sistem Peminjaman Barang</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Poppins',sans-serif;
}

body{
  min-height:100vh;
  background:
    radial-gradient(900px at 20% 20%, #fbc2eb55, transparent 60%),
    radial-gradient(800px at 80% 70%, #78a3eb55, transparent 60%),
    linear-gradient(135deg,#e9eef7,#dbe4f3);
  color:#334155;
  overflow-x:hidden;
}

.glass{
  background:rgba(255,255,255,0.55);
  backdrop-filter:blur(18px);
  border:1px solid rgba(255,255,255,0.6);
  border-radius:20px;
  box-shadow:0 15px 35px rgba(0,0,0,0.08);
  transition:.3s ease;
}

.glass:hover{
  transform:translateY(-4px);
}

.container{
  max-width:1400px;
  margin:0 auto;
  padding:0 20px;
}

/* HERO */
.hero{
  display:grid;
  grid-template-columns:1.1fr 1fr;
  gap:70px;
  padding:120px 0 60px;
  align-items:center;
}

.hero-text h1{
  font-size:52px;
  line-height:1.15;
  margin-bottom:26px;
  color:#1e293b;
}

.hero-text p{
  max-width:540px;
  color:#475569;
  margin-bottom:38px;
}

.hero-btns{
  display:flex;
  gap:16px;
  flex-wrap:wrap;
}

.hero-btns button{
  padding:16px 36px;
  border:none;
  border-radius:14px;
  font-weight:600;
  cursor:pointer;
  font-size:15px;
  transition:all 0.3s;
}

.primary{
  background:linear-gradient(135deg,#8b9cf7,#c084fc);
  color:white;
}

.primary:hover{
  background:linear-gradient(135deg,#7a8cf6,#b074f2);
  box-shadow:0 8px 20px rgba(139,156,247,0.3);
}

.secondary{
  background:white;
  color:#334155;
  border:1px solid #e2e8f0;
}

.secondary:hover{
  background:#f8fafc;
  border-color:#cbd5e1;
}

.visual{
  position:relative;
}

.laptop{
  padding:28px;
}

.laptop h4{
  margin-bottom:6px;
  color:#1e293b;
}

.laptop span{
  font-size:13px;
  color:#64748b;
}

.float{
  position:absolute;
  padding:18px;
  width:190px;
}

.float.a{
  top:-35px;
  left:-45px;
}

.float.b{
  bottom:-45px;
  right:-30px;
}

/* FEATURES */
.features-wrap{
  padding:0 0 60px;
}

.features{
  display:grid;
  grid-template-columns:repeat(5,1fr);
  gap:22px;
  padding:26px;
}

.feature{
  padding:20px;
  text-align:center;
  cursor:pointer;
}

.feature h4{
  margin-top:12px;
  color:#1e293b;
}

.feature p{
  font-size:13px;
  color:#64748b;
  margin-top:6px;
}

/* TOOLS SECTION */
.tools-section{
  padding:0 0 100px;
}

.tools-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:30px;
}

.tools-header h2{
  font-size:32px;
  color:#1e293b;
}

.tools-header p{
  color:#64748b;
  max-width:500px;
}

.view-all-btn{
  padding:12px 24px;
  background:white;
  border:1px solid #e2e8f0;
  border-radius:10px;
  color:#334155;
  cursor:pointer;
  transition:all 0.3s;
  font-weight:500;
  text-decoration:none;
  display:inline-flex;
  align-items:center;
  gap:8px;
}

.view-all-btn:hover{
  background:#f8fafc;
  border-color:#cbd5e1;
  transform:translateY(-2px);
}

/* TOOLS GRID */
.tools-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill, minmax(300px, 1fr));
  gap:24px;
}

.tool-card{
  padding:24px;
  position:relative;
  overflow:hidden;
  cursor:pointer;
  text-decoration:none;
  color:inherit;
  display:block;
}

.tool-card::before{
  content:'';
  position:absolute;
  top:0;
  left:0;
  right:0;
  height:4px;
  background:linear-gradient(135deg,#8b9cf7,#c084fc);
}

/* FOTO ALAT STYLE */
.tool-photo-container{
  width:100%;
  height:180px;
  border-radius:12px;
  overflow:hidden;
  margin-bottom:15px;
  position:relative;
  background:#f8fafc;
  border:1px solid #e2e8f0;
}

.tool-photo{
  width:100%;
  height:100%;
  object-fit:cover;
  transition:transform 0.3s ease;
}

.tool-photo:hover{
  transform:scale(1.05);
}

.tool-icon-fallback{
  width:100%;
  height:100%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:48px;
  color:#94a3b8;
}

.tool-camera .tool-icon-fallback{background:linear-gradient(135deg,#93c5fd,#60a5fa);color:white;}
.tool-laptop .tool-icon-fallback{background:linear-gradient(135deg,#86efac,#4ade80);color:white;}
.tool-projector .tool-icon-fallback{background:linear-gradient(135deg,#fbbf24,#f59e0b);color:white;}
.tool-sound .tool-icon-fallback{background:linear-gradient(135deg,#c084fc,#a855f7);color:white;}
.tool-tools .tool-icon-fallback{background:linear-gradient(135deg,#f87171,#ef4444);color:white;}
.tool-other .tool-icon-fallback{background:linear-gradient(135deg,#a78bfa,#8b5cf6);color:white;}

.tool-header{
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  margin-bottom:10px;
}

.tool-name{
  font-size:18px;
  font-weight:600;
  color:#1e293b;
  margin-bottom:5px;
}

.tool-code{
  font-size:14px;
  color:#64748b;
  margin-bottom:10px;
}

.tool-status{
  padding:4px 12px;
  border-radius:20px;
  font-size:12px;
  font-weight:600;
}

.status-available{
  background:#d1fae5;
  color:#065f46;
}

.status-borrowed{
  background:#fef3c7;
  color:#92400e;
}

.status-maintenance{
  background:#fee2e2;
  color:#991b1b;
}

.tool-desc{
  font-size:14px;
  color:#475569;
  line-height:1.5;
  margin-bottom:15px;
  display:-webkit-box;
  -webkit-line-clamp:2;
  -webkit-box-orient:vertical;
  overflow:hidden;
}

.tool-footer{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding-top:15px;
  border-top:1px solid #e2e8f0;
}

.tool-price{
  font-size:20px;
  font-weight:700;
  color:#1e293b;
}

.tool-stock{
  font-size:14px;
  color:#64748b;
}

.tool-stock strong{
  color:#1e293b;
}

/* STATS */
.stats{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:20px;
  margin-bottom:40px;
}

.stat-card{
  padding:24px;
  text-align:center;
}

.stat-card h3{
  font-size:32px;
  color:#1e293b;
  margin-bottom:5px;
}

.stat-card p{
  color:#64748b;
  font-size:14px;
}

/* FOOTER */
.footer{
  text-align:center;
  padding:40px 0;
  color:#64748b;
  border-top:1px solid rgba(255,255,255,0.4);
  margin-top:40px;
}

/* RESPONSIVE */
@media(max-width:1200px){
  .hero{
    gap:40px;
  }
  
  .features{
    grid-template-columns:repeat(3,1fr);
  }
  
  .tools-grid{
    grid-template-columns:repeat(2,1fr);
  }
}

@media(max-width:992px){
  .hero{
    grid-template-columns:1fr;
    padding:80px 0 40px;
  }
  
  .tools-grid{
    grid-template-columns:1fr;
  }
  
  .stats{
    grid-template-columns:repeat(2,1fr);
  }
  
  .tools-header{
    flex-direction:column;
    align-items:flex-start;
    gap:20px;
  }
}

@media(max-width:768px){
  .hero-text h1{
    font-size:36px;
  }
  
  .features{
    grid-template-columns:1fr 1fr;
    gap:15px;
  }
  
  .stats{
    grid-template-columns:1fr;
  }
}
</style>
</head>

<body>

<div class="container">

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-text">
      <h1>Clean & Modern<br>Sistem Peminjaman Barang</h1>
      <p>
        Solusi digital untuk peminjaman inventaris yang rapi,
        transparan, dan mudah digunakan. Temukan berbagai alat berkualitas untuk kebutuhan Anda.
      </p>

      <div class="hero-btns">
        <a href="{{ route('login') }}">
          <button class="primary">
            <i class="fas fa-sign-in-alt"></i> Login
          </button>
        </a>
        <a href="{{ route('register') }}">
          <button class="secondary">
            <i class="fas fa-user-plus"></i> Register
          </button>
        </a>
      </div>
    </div>

    <div class="visual">
      <div class="laptop glass">
        <h4><i class="fas fa-boxes"></i> Inventory System</h4>
        <span>Kelola barang & status realtime</span>
      </div>

      <div class="float a glass">
        <h4><i class="fas fa-exchange-alt"></i> Borrowing</h4>
        <span>Tracking otomatis</span>
      </div>

      <div class="float b glass">
        <h4><i class="fas fa-chart-bar"></i> Report</h4>
        <span>Data aman & rapi</span>
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section class="features-wrap">
    <div class="features glass">
      <div class="feature">
        <i class="fas fa-camera fa-2x"></i>
        <h4>Multimedia</h4>
        <p>Kamera & proyektor</p>
      </div>
      <div class="feature">
        <i class="fas fa-laptop fa-2x"></i>
        <h4>IT Device</h4>
        <p>Laptop & network</p>
      </div>
      <div class="feature">
        <i class="fas fa-tools fa-2x"></i>
        <h4>Tools</h4>
        <p>Teknis & support</p>
      </div>
      <div class="feature">
        <i class="fas fa-volume-up fa-2x"></i>
        <h4>Sound System</h4>
        <p>Audio & speaker</p>
      </div>
      <div class="feature">
        <i class="fas fa-th-large fa-2x"></i>
        <h4>Lainnya</h4>
        <p>Berbagai alat lain</p>
      </div>
    </div>
  </section>

  <!-- STATS -->
  @if(isset($stats))
  <div class="stats">
    <div class="stat-card glass">
      <h3>{{ number_format($stats['total_tools']) }}</h3>
      <p>Total Alat</p>
    </div>
    <div class="stat-card glass">
      <h3>{{ number_format($stats['available_tools']) }}</h3>
      <p>Alat Tersedia</p>
    </div>
    <div class="stat-card glass">
      <h3>{{ number_format($stats['total_categories']) }}</h3>
      <p>Kategori</p>
    </div>
    <div class="stat-card glass">
      <h3>{{ number_format($stats['successful_rentals']) }}</h3>
      <p>Peminjaman</p>
    </div>
  </div>
  @endif

  <!-- TOOLS SECTION -->
  <section class="tools-section">
    <div class="tools-header">
      <div>
        <h2><i class="fas fa-toolbox"></i> Alat Tersedia</h2>
        <p>Alat yang tersedia di sistem kami</p>
      </div>
      @if(isset($tools) && count($tools) > 0)
      <a href="{{ route('tools.index') }}" class="view-all-btn glass">
        <i class="fas fa-eye"></i> Lihat Semua Alat
      </a>
      @endif
    </div>

    <!-- TOOLS GRID - HANYA DATA REAL DARI DATABASE -->
    <div class="tools-grid" id="toolsGrid">
      @if(isset($tools) && count($tools) > 0)
        @foreach($tools as $tool)
          @php
            // Determine icon class based on category
            $iconClass = 'tool-other';
            $icon = 'fas fa-toolbox';
            
            if ($tool->category) {
                $categoryName = strtolower($tool->category->name);
                if (str_contains($categoryName, 'camera') || str_contains($categoryName, 'multimedia')) {
                    $iconClass = 'tool-camera';
                    $icon = 'fas fa-camera';
                } elseif (str_contains($categoryName, 'laptop') || str_contains($categoryName, 'it')) {
                    $iconClass = 'tool-laptop';
                    $icon = 'fas fa-laptop';
                } elseif (str_contains($categoryName, 'sound') || str_contains($categoryName, 'audio')) {
                    $iconClass = 'tool-sound';
                    $icon = 'fas fa-volume-up';
                } elseif (str_contains($categoryName, 'tool')) {
                    $iconClass = 'tool-tools';
                    $icon = 'fas fa-tools';
                }
            }
            
            // Determine status
            $statusClass = 'status-available';
            $statusText = 'Tersedia';
            if ($tool->status === 'maintenance') {
                $statusClass = 'status-maintenance';
                $statusText = 'Maintenance';
            } elseif ($tool->status === 'borrowed' || $tool->stock_available == 0) {
                $statusClass = 'status-borrowed';
                $statusText = 'Sedang Dipinjam';
            } elseif ($tool->stock_available < 3) {
                $statusText = 'Stok Terbatas';
            }
            
            // Check if tool has photo
            $hasPhoto = !empty($tool->photo);
            $photoUrl = $hasPhoto ? asset('storage/' . $tool->photo) : '';
            
            // Determine description
            $description = $tool->description ?? 'Tidak ada deskripsi';
          @endphp
          
          <a href="{{ route('tools.show', $tool->id) }}" class="tool-card glass">
            <!-- FOTO ATAU ICON -->
            <div class="tool-photo-container {{ $iconClass }}">
              @if($hasPhoto)
                <img src="{{ $photoUrl }}" alt="{{ $tool->name }}" class="tool-photo">
              @else
                <div class="tool-icon-fallback">
                  <i class="{{ $icon }}"></i>
                </div>
              @endif
            </div>
            
            <div class="tool-header">
              <div>
                <div class="tool-name">{{ $tool->name }}</div>
                <div class="tool-code">{{ $tool->code }}</div>
              </div>
              <div class="tool-status {{ $statusClass }}">
                {{ $statusText }}
              </div>
            </div>
            
            <div class="tool-desc">{{ $description }}</div>
            
            <div class="tool-footer">
              <div class="tool-price">Rp {{ number_format($tool->rental_price, 0, ',', '.') }}/hari</div>
              <div class="tool-stock">Stok: <strong>{{ $tool->stock_available }}/{{ $tool->stock_total }}</strong></div>
            </div>
          </a>
        @endforeach
      @else
        <!-- KALAU TIDAK ADA ALAT DI DATABASE -->
        <div style="grid-column:1/-1;text-align:center;padding:60px;">
          <div class="glass" style="padding:40px;max-width:500px;margin:0 auto;">
            <i class="fas fa-box-open fa-4x" style="color:#cbd5e1;margin-bottom:20px;"></i>
            <h3 style="color:#64748b;margin-bottom:10px;">Belum Ada Alat Tersedia</h3>
            <p style="color:#94a3b8;">Saat ini belum ada alat yang tersedia untuk dipinjam.</p>
            <p style="color:#94a3b8;font-size:14px;margin-top:20px;">
              Silakan hubungi administrator untuk informasi lebih lanjut.
            </p>
          </div>
        </div>
      @endif
    </div>
  </section>

  <!-- FOOTER -->
  <div class="footer">
    <p>© {{ date('Y') }} Sistem Peminjaman Barang. All rights reserved.</p>
    <p style="margin-top:10px;font-size:14px;">
      <i class="fas fa-phone"></i> (021) 1234-5678 | 
      <i class="fas fa-envelope"></i> info@peminjaman.com |
      <i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia
    </p>
  </div>
</div>

<script>
// Hanya untuk efek hover
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.feature').forEach(card => {
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-5px)';
      this.style.boxShadow = '0 20px 40px rgba(0,0,0,0.12)';
    });
    
    card.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0)';
      this.style.boxShadow = '0 15px 35px rgba(0,0,0,0.08)';
    });
  });
  
  // Efek hover untuk foto alat
  document.querySelectorAll('.tool-photo-container').forEach(container => {
    container.addEventListener('mouseenter', function() {
      const img = this.querySelector('.tool-photo');
      if (img) {
        img.style.transform = 'scale(1.05)';
      }
    });
    
    container.addEventListener('mouseleave', function() {
      const img = this.querySelector('.tool-photo');
      if (img) {
        img.style.transform = 'scale(1)';
      }
    });
  });
});
</script>
</body>
</html>
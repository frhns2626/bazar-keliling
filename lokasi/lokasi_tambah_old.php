<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'koneksi.php';
include 'google_maps_config.php';

// Proses form jika ada data yang dikirim
if ($_POST) {
    $nama_lokasi = mysqli_real_escape_string($koneksi, $_POST['nama_lokasi']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $latitude = mysqli_real_escape_string($koneksi, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($koneksi, $_POST['longitude']);
    
    $query = "INSERT INTO lokasi (nama_lokasi, alamat, latitude, longitude) VALUES ('$nama_lokasi', '$alamat', '$latitude', '$longitude')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data lokasi berhasil ditambahkan!'); window.location='lokasi.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Lokasi - Bazar Keliling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/custom.css" rel="stylesheet">
    <style>
        #map {
            height: 400px;
            width: 100%;
            border-radius: 10px;
            border: 2px solid #e9ecef;
        }
        .map-container {
            position: relative;
        }
        .map-info {
            position: absolute;
            top: 10px;
            right: 10px;
            background: white;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            font-size: 12px;
        }
    </style>
</head>
<body class="page-container">
    <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4 page-transition">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center slide-in-left">
                    <div>
                        <h2 class="mb-0 gradient-text">
                            <i class="fas fa-plus me-2"></i>
                            Tambah Lokasi Baru
                        </h2>
                        <p class="text-muted mb-0">Tambahkan lokasi bazar keliling baru</p>
                    </div>
                    <a href="lokasi.php" class="btn btn-secondary btn-lg hover-lift scale-in">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card-enhanced slide-in-right hover-lift">
                    <div class="card-body-modern p-4">
                        <form method="POST" id="lokasiForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_lokasi" class="form-label fw-semibold">
                                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>Nama Lokasi
                                    </label>
                                    <input type="text" class="form-control form-control-modern" id="nama_lokasi" name="nama_lokasi" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="alamat" class="form-label fw-semibold">
                                        <i class="fas fa-location-dot me-2 text-success"></i>Alamat
                                    </label>
                                    <div class="input-group">
                                        <textarea class="form-control form-control-modern" id="alamat" name="alamat" rows="3" required></textarea>
                                        <button type="button" class="btn btn-outline-primary" onclick="searchLocationFromInput()" title="Cari lokasi di peta">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="latitude" class="form-label fw-semibold">
                                        <i class="fas fa-globe me-2 text-info"></i>Latitude
                                    </label>
                                    <div class="input-group">
                                        <input type="number" step="any" class="form-control form-control-modern" id="latitude" name="latitude" placeholder="-6.2088">
                                        <button type="button" class="btn btn-outline-secondary" onclick="getCurrentLocation()" title="Gunakan lokasi saat ini">
                                            <i class="fas fa-crosshairs"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="longitude" class="form-label fw-semibold">
                                        <i class="fas fa-globe me-2 text-info"></i>Longitude
                                    </label>
                                    <input type="number" step="any" class="form-control form-control-modern" id="longitude" name="longitude" placeholder="106.8456">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-map me-2 text-warning"></i>Pilih Lokasi di Peta
                                </label>
                                <div class="map-container">
                                    <div id="map"></div>
                                    <div class="map-info">
                                        <strong>Petunjuk:</strong><br>
                                        Klik pada peta untuk<br>
                                        memilih lokasi
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-enhanced btn-lg hover-lift">
                                    <i class="fas fa-save me-2"></i>Simpan Lokasi
                                </button>
                                <a href="lokasi.php" class="btn btn-outline-secondary btn-lg hover-lift">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card-enhanced slide-in-left hover-lift">
                    <div class="card-body-modern p-4">
                        <h5 class="fw-semibold mb-3">
                            <i class="fas fa-info-circle me-2 text-info"></i>
                            Informasi
                        </h5>
                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb me-2"></i>
                            <strong>Cara menggunakan:</strong>
                            <ol class="mb-0 mt-2">
                                <li>Isi nama lokasi dan alamat</li>
                                <li><strong>Pilih salah satu cara:</strong>
                                    <ul>
                                        <li>Klik tombol 🔍 untuk mencari alamat</li>
                                        <li>Klik tombol 🎯 untuk lokasi saat ini</li>
                                        <li>Input koordinat manual</li>
                                        <li>Klik pada peta</li>
                                    </ul>
                                </li>
                                <li>Koordinat akan otomatis terisi</li>
                                <li>Klik "Simpan Lokasi" untuk menyimpan</li>
                            </ol>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Tips:</strong><br>
                            Jika pencarian alamat gagal, Anda bisa:<br>
                            • Input koordinat secara manual<br>
                            • Gunakan lokasi saat ini<br>
                            • Klik langsung pada peta
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let map;
        let marker;
        let infoWindow;

        function initMap() {
            try {
                // Default location (Jakarta)
                const defaultLocation = { lat: -6.2088, lng: 106.8456 };
                
                map = new google.maps.Map(document.getElementById("map"), {
                    zoom: 13,
                    center: defaultLocation,
                    mapTypeId: google.maps.MapTypeId.ROADMAP
                });

                // Add click listener to map
                map.addListener("click", (event) => {
                    const lat = event.latLng.lat();
                    const lng = event.latLng.lng();
                    
                    // Update form fields
                    document.getElementById("latitude").value = lat.toFixed(8);
                    document.getElementById("longitude").value = lng.toFixed(8);
                    
                    // Remove existing marker
                    if (marker) {
                        marker.setMap(null);
                    }
                    
                    // Add new marker
                    marker = new google.maps.Marker({
                        position: event.latLng,
                        map: map,
                        title: "Lokasi Terpilih"
                    });
                    
                    // Close existing info window
                    if (infoWindow) {
                        infoWindow.close();
                    }
                    
                    // Show coordinates in info window
                    infoWindow = new google.maps.InfoWindow({
                        content: `
                            <div>
                                <strong>Koordinat Terpilih:</strong><br>
                                Lat: ${lat.toFixed(8)}<br>
                                Lng: ${lng.toFixed(8)}
                            </div>
                        `
                    });
                    infoWindow.open(map, marker);
                });

                // Add listener untuk alamat input
                const alamatInput = document.getElementById('alamat');
                alamatInput.addEventListener('blur', function() {
                    const alamat = this.value.trim();
                    if (alamat) {
                        searchLocation(alamat);
                    }
                });

                // Add Enter key listener untuk alamat
                alamatInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const alamat = this.value.trim();
                        if (alamat) {
                            searchLocation(alamat);
                        }
                    }
                });

            } catch (error) {
                console.error('Error initializing map:', error);
                showMapError();
            }
        }

        function searchLocation(alamat) {
            if (!map) return;

            // Show loading indicator
            const searchButton = document.querySelector('button[onclick="searchLocationFromInput()"]');
            const originalText = searchButton.innerHTML;
            searchButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            searchButton.disabled = true;

            const geocoder = new google.maps.Geocoder();
            
            // Coba pencarian dengan berbagai strategi
            const searchQueries = [
                alamat, // Alamat lengkap
                simplifyAddress(alamat), // Alamat disederhanakan
                alamat.split(',')[0], // Hanya nama jalan
                alamat.split(',')[1] ? alamat.split(',')[1].trim() : '', // Kelurahan
                alamat.split(',')[2] ? alamat.split(',')[2].trim() : '', // Kota
                'Simongan, Semarang', // Fallback untuk Simongan
                'Semarang' // Fallback umum
            ].filter(query => query && query.length > 2);

            let currentQueryIndex = 0;

            function tryNextQuery() {
                if (currentQueryIndex >= searchQueries.length) {
                    // Semua query gagal
                    searchButton.innerHTML = originalText;
                    searchButton.disabled = false;
                    alert('Alamat tidak ditemukan. Silakan klik langsung pada peta untuk memilih koordinat.');
                    return;
                }

                const query = searchQueries[currentQueryIndex];
                console.log(`Trying query ${currentQueryIndex + 1}/${searchQueries.length}:`, query);

                geocoder.geocode({ 
                    address: query,
                    region: 'ID'
                }, function(results, status) {
                    if (status === 'OK' && results[0]) {
                        const location = results[0].geometry.location;
                        
                        // Center map ke lokasi yang ditemukan
                        map.setCenter(location);
                        map.setZoom(15);
                        
                        // Remove existing marker
                        if (marker) {
                            marker.setMap(null);
                        }
                        
                        // Add marker di lokasi yang ditemukan
                        marker = new google.maps.Marker({
                            position: location,
                            map: map,
                            title: query
                        });
                        
                        // Close existing info window
                        if (infoWindow) {
                            infoWindow.close();
                        }
                        
                        // Show info window dengan alamat
                        infoWindow = new google.maps.InfoWindow({
                            content: `
                                <div>
                                    <strong>Lokasi Ditemukan:</strong><br>
                                    ${query}<br><br>
                                    <strong>Koordinat:</strong><br>
                                    Lat: ${location.lat().toFixed(8)}<br>
                                    Lng: ${location.lng().toFixed(8)}<br><br>
                                    <small style="color: #666;">Klik pada peta untuk memilih koordinat yang tepat</small>
                                </div>
                            `
                        });
                        infoWindow.open(map, marker);
                        
                        // Auto-fill koordinat
                        document.getElementById("latitude").value = location.lat().toFixed(8);
                        document.getElementById("longitude").value = location.lng().toFixed(8);
                        
                        // Reset button
                        searchButton.innerHTML = originalText;
                        searchButton.disabled = false;
                        
                    } else {
                        console.log(`Query failed: ${query}, status: ${status}`);
                        currentQueryIndex++;
                        setTimeout(tryNextQuery, 500); // Delay sebelum query berikutnya
                    }
                });
            }

            tryNextQuery();
        }

        function simplifyAddress(alamat) {
            // Hapus kode pos dan informasi yang tidak perlu
            let simplified = alamat
                .replace(/\d{5}/g, '') // Hapus kode pos
                .replace(/Kec\.\s*/g, '') // Hapus "Kec."
                .replace(/Kota\s*/g, '') // Hapus "Kota"
                .replace(/Jawa\s+Tengah/g, 'Jateng') // Singkat Jawa Tengah
                .replace(/\s+/g, ' ') // Hapus spasi berlebih
                .trim();
            
            return simplified;
        }


        function searchLocationFromInput() {
            const alamat = document.getElementById('alamat').value.trim();
            console.log('Searching for address:', alamat);
            
            if (alamat) {
                if (typeof google === 'undefined' || !google.maps) {
                    alert('Google Maps belum dimuat. Silakan refresh halaman dan coba lagi.');
                    return;
                }
                searchLocation(alamat);
            } else {
                alert('Silakan isi alamat terlebih dahulu');
            }
        }

        function getCurrentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        document.getElementById('latitude').value = lat.toFixed(8);
                        document.getElementById('longitude').value = lng.toFixed(8);
                        
                        // Update map jika ada
                        if (map) {
                            const location = { lat: lat, lng: lng };
                            map.setCenter(location);
                            map.setZoom(15);
                            
                            if (marker) {
                                marker.setMap(null);
                            }
                            
                            marker = new google.maps.Marker({
                                position: location,
                                map: map,
                                title: "Lokasi Saat Ini"
                            });
                        }
                        
                        alert('Lokasi saat ini berhasil didapatkan!');
                    },
                    function(error) {
                        console.error('Geolocation error:', error);
                        alert('Tidak dapat mendapatkan lokasi saat ini. Silakan input koordinat secara manual.');
                    }
                );
            } else {
                alert('Browser tidak mendukung geolocation. Silakan input koordinat secara manual.');
            }
        }

        function showMapError() {
            const mapContainer = document.getElementById("map");
            mapContainer.innerHTML = `
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; background: #f8f9fa; border-radius: 10px; padding: 20px;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #ffc107; margin-bottom: 15px;"></i>
                    <h5 style="color: #6c757d; margin-bottom: 10px;">Google Maps Tidak Dapat Dimuat</h5>
                    <p style="color: #6c757d; text-align: center; margin-bottom: 20px;">
                        Silakan konfigurasi API key Google Maps di file <code>google_maps_config.php</code>
                    </p>
                    <div style="background: white; padding: 15px; border-radius: 8px; border-left: 4px solid #007bff;">
                        <small style="color: #6c757d;">
                            <strong>Cara mengatasi:</strong><br>
                            1. Dapatkan API key dari Google Cloud Console<br>
                            2. Edit file google_maps_config.php<br>
                            3. Ganti 'YOUR_API_KEY' dengan API key Anda
                        </small>
                    </div>
                </div>
            `;
        }

        // Fallback jika Google Maps gagal dimuat
        function googleMapsError() {
            console.error('Google Maps failed to load');
            showMapError();
        }

        // Form validation
        document.getElementById('lokasiForm').addEventListener('submit', function(e) {
            const latitude = document.getElementById('latitude').value;
            const longitude = document.getElementById('longitude').value;
            
            if (!latitude || !longitude) {
                e.preventDefault();
                alert('Silakan isi koordinat latitude dan longitude terlebih dahulu! Anda bisa:\n1. Klik tombol 🔍 untuk mencari alamat\n2. Klik tombol 🎯 untuk lokasi saat ini\n3. Input koordinat secara manual');
                return false;
            }
        });
    </script>
    
    <!-- Google Maps API -->
    <script async defer src="<?php echo getGoogleMapsScript(); ?>" onerror="googleMapsError()"></script>
</body>
</html>
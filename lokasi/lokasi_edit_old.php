<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'koneksi.php';
include 'google_maps_config.php';

$id = $_GET['id'];
$lokasi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM lokasi WHERE id='$id'"));

if (!$lokasi) {
    echo "<script>alert('Data lokasi tidak ditemukan!'); window.location='lokasi.php';</script>";
    exit;
}

// Proses form jika ada data yang dikirim
if ($_POST) {
    $nama_lokasi = mysqli_real_escape_string($koneksi, $_POST['nama_lokasi']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $latitude = mysqli_real_escape_string($koneksi, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($koneksi, $_POST['longitude']);
    
    $query = "UPDATE lokasi SET nama_lokasi='$nama_lokasi', alamat='$alamat', latitude='$latitude', longitude='$longitude' WHERE id='$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data lokasi berhasil diperbarui!'); window.location='lokasi.php';</script>";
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
    <title>Edit Lokasi - Bazar Keliling</title>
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
                            <i class="fas fa-edit me-2"></i>
                            Edit Lokasi
                        </h2>
                        <p class="text-muted mb-0">Edit data lokasi bazar keliling</p>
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
                                    <input type="text" class="form-control form-control-modern" id="nama_lokasi" name="nama_lokasi" value="<?php echo htmlspecialchars($lokasi['nama_lokasi']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="alamat" class="form-label fw-semibold">
                                        <i class="fas fa-location-dot me-2 text-success"></i>Alamat
                                    </label>
                                    <div class="input-group">
                                        <textarea class="form-control form-control-modern" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($lokasi['alamat']); ?></textarea>
                                        <button type="button" class="btn btn-outline-primary" onclick="searchLocationFromInput()" title="Cari lokasi di peta">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="latitude" class="form-label fw-semibold">
                                        <i class="fas fa-globe me-2 text-info"></i>Latitude
                                    </label>
                                    <input type="number" step="any" class="form-control form-control-modern" id="latitude" name="latitude" value="<?php echo $lokasi['latitude']; ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="longitude" class="form-label fw-semibold">
                                        <i class="fas fa-globe me-2 text-info"></i>Longitude
                                    </label>
                                    <input type="number" step="any" class="form-control form-control-modern" id="longitude" name="longitude" value="<?php echo $lokasi['longitude']; ?>" readonly>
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
                                        mengubah lokasi
                                    </div>
                                </div>
  </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-enhanced btn-lg hover-lift">
                                    <i class="fas fa-save me-2"></i>Update Lokasi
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
                                <li>Edit nama lokasi dan alamat</li>
                                <li>Klik pada peta untuk mengubah koordinat</li>
                                <li>Koordinat akan otomatis terupdate</li>
                                <li>Klik "Update Lokasi" untuk menyimpan</li>
                            </ol>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Perhatian:</strong><br>
                            Pastikan koordinat sudah benar sebelum menyimpan perubahan.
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
        let initialLocation;

        function initMap() {
            // Use existing coordinates or default to Jakarta
            const existingLat = parseFloat(<?php echo $lokasi['latitude'] ? $lokasi['latitude'] : '-6.2088'; ?>);
            const existingLng = parseFloat(<?php echo $lokasi['longitude'] ? $lokasi['longitude'] : '106.8456'; ?>);
            
            initialLocation = { lat: existingLat, lng: existingLng };
            
            map = new google.maps.Map(document.getElementById("map"), {
                zoom: 15,
                center: initialLocation,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            });

            // Add initial marker if coordinates exist
            if (<?php echo $lokasi['latitude'] ? 'true' : 'false'; ?>) {
                marker = new google.maps.Marker({
                    position: initialLocation,
                    map: map,
                    title: "<?php echo htmlspecialchars($lokasi['nama_lokasi']); ?>"
                });
                
                infoWindow = new google.maps.InfoWindow({
                    content: `
                        <div>
                            <strong><?php echo htmlspecialchars($lokasi['nama_lokasi']); ?></strong><br>
                            <?php echo htmlspecialchars($lokasi['alamat']); ?><br><br>
                            <strong>Koordinat:</strong><br>
                            Lat: ${existingLat.toFixed(8)}<br>
                            Lng: ${existingLng.toFixed(8)}
                        </div>
                    `
                });
                infoWindow.open(map, marker);
            }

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
        }

        function searchLocation(alamat) {
            if (!map) return;

            const geocoder = new google.maps.Geocoder();
            
            // Tambahkan region Indonesia untuk hasil yang lebih akurat
            geocoder.geocode({ 
                address: alamat,
                region: 'ID' // Indonesia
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
                        title: alamat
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
                                ${alamat}<br><br>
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
                    
                } else {
                    console.error('Geocoding failed:', status);
                    
                    // Coba dengan query yang lebih sederhana
                    const simplifiedAddress = simplifyAddress(alamat);
                    if (simplifiedAddress !== alamat) {
                        console.log('Trying simplified address:', simplifiedAddress);
                        searchLocation(simplifiedAddress);
                    } else if (!tryAlternativeSearch(alamat)) {
                        alert('Alamat tidak ditemukan. Silakan coba dengan alamat yang lebih spesifik atau klik langsung pada peta untuk memilih koordinat.');
                    }
                }
            });
        }

        function tryAlternativeSearch(alamat) {
            const alternatives = [
                // Coba dengan bagian alamat yang lebih umum
                alamat.split(',')[0], // Hanya nama jalan
                alamat.split(',')[1] ? alamat.split(',')[1].trim() : '', // Kelurahan/Kecamatan
                alamat.split(',')[2] ? alamat.split(',')[2].trim() : '', // Kota
                // Coba dengan kata kunci utama
                alamat.match(/Jl\.\s*[^,]+/)?.[0] || '', // Nama jalan
                alamat.match(/[^,]+Simongan[^,]*/)?.[0] || '', // Simongan
                alamat.match(/Semarang[^,]*/)?.[0] || '' // Semarang
            ].filter(alt => alt && alt.length > 3);

            for (let i = 0; i < alternatives.length; i++) {
                if (alternatives[i]) {
                    console.log('Trying alternative:', alternatives[i]);
                    searchLocation(alternatives[i]);
                    return true;
                }
            }
            return false;
        }

        function searchLocationFromInput() {
            const alamat = document.getElementById('alamat').value.trim();
            if (alamat) {
                searchLocation(alamat);
            } else {
                alert('Silakan isi alamat terlebih dahulu');
            }
        }

        // Form validation
        document.getElementById('lokasiForm').addEventListener('submit', function(e) {
            const latitude = document.getElementById('latitude').value;
            const longitude = document.getElementById('longitude').value;
            
            if (!latitude || !longitude) {
                e.preventDefault();
                alert('Silakan pilih lokasi di peta terlebih dahulu!');
                return false;
            }
        });
    </script>
    
    <!-- Google Maps API -->
    <script async defer src="<?php echo getGoogleMapsScript(); ?>"></script>
</body>
</html>
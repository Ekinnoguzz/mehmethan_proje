# HEDSS Project - Modern PHP Architecture

## 📁 Proje Yapısı

```
HEDSS_Project_Root/
│
├── config/              # SYSTEM CONFIGURATION
│   └── db.php           (PDO Database Connection & Security Settings)
│
├── core/                # APPLICATION LOGIC
│   ├── Auth.php         (Login/Register Logic & Session Management)
│   └── Router.php       (URL Routing Mechanism)
│
├── public/              # CLIENT SIDE (Frontend Deliverables)
│   ├── css/             (Stylesheets)
│   ├── js/              (Interactivity)
│   ├── images/          (Images)
│   ├── .htaccess        (URL Rewriting)
│   └── index.php        (Main Entry Point)
│
└── views/               # PRESENTATION LAYER
    ├── layout/
    │   ├── header.php
    │   └── footer.php
    ├── auth/
    │   ├── login.php
    │   └── register.php
    ├── university/
    │   ├── list.php     (Lists all universities)
    │   └── detail.php   (Shows specific university & reviews)
    └── home.php         (Homepage)
```

## 🚀 Kurulum Adımları

### 1. Dosyaları Taşıma

Eski projedeki dosyaları yeni yapıya taşıyın:

```powershell
# CSS dosyalarını taşıyın (eğer varsa)
Copy-Item "c:\Users\hp\OneDrive\Masaüstü\behiye foto\project_management\css\*" -Destination "c:\Users\hp\OneDrive\Masaüstü\behiye foto\project_management\HEDSS_Project_Root\public\css\" -Recurse -Force

# Images klasörünü taşıyın
Copy-Item "c:\Users\hp\OneDrive\Masaüstü\behiye foto\project_management\images\*" -Destination "c:\Users\hp\OneDrive\Masaüstü\behiye foto\project_management\HEDSS_Project_Root\public\images\" -Recurse -Force
```

### 2. Veritabanı Yapılandırması

`config/db.php` dosyasındaki veritabanı bilgilerini güncelleyin:

```php
private $host = 'localhost';
private $dbname = 'nextuni';
private $username = 'root';
private $password = '';
```

### 3. Web Sunucusu Yapılandırması

#### Apache ile:
- `.htaccess` dosyaları zaten oluşturuldu
- `mod_rewrite` modülünün aktif olduğundan emin olun
- Document Root'u `HEDSS_Project_Root/public` klasörüne ayarlayın

#### PHP Built-in Server ile (Geliştirme):
```powershell
cd "c:\Users\hp\OneDrive\Masaüstü\behiye foto\project_management\HEDSS_Project_Root\public"
php -S localhost:8000
```

## 🎯 Özellikler

### ✅ Tamamlanan Özellikler:
- **MVC-benzeri Mimari**: Temiz kod yapısı
- **Routing Sistemi**: Modern URL yapısı (`/universities`, `/university/1`)
- **Authentication**: Login/Register/Logout sistemi
- **Session Management**: Güvenli oturum yönetimi
- **PDO Database**: Prepared statements ile SQL injection koruması
- **Security Functions**: Input sanitization, password hashing
- **Responsive Views**: Modern UI tasarımı
- **Review System**: Üniversite yorumlama sistemi

### 📋 URL Yapısı:
- `GET /` - Ana sayfa
- `GET /universities` - Tüm üniversiteler
- `GET /university/:id` - Üniversite detayı
- `POST /university/:id/review` - Yorum ekleme
- `GET /login` - Giriş sayfası
- `POST /login` - Giriş işlemi
- `GET /register` - Kayıt sayfası
- `POST /register` - Kayıt işlemi
- `GET /logout` - Çıkış
- `GET /about` - Hakkımızda
- `GET /contact` - İletişim

## 🔧 Kullanım

### Yeni Route Ekleme:

```php
// public/index.php içinde
$router->get('/yeni-sayfa', function() use ($auth, $pdo) {
    $title = 'Yeni Sayfa';
    require_once __DIR__ . '/../views/layout/header.php';
    
    echo '<h1>Merhaba Dünya</h1>';
    
    require_once __DIR__ . '/../views/layout/footer.php';
});
```

### Auth Kontrolü:

```php
// Giriş gerekli sayfalar için
$router->get('/protected', function() use ($auth) {
    if (!$auth->isLoggedIn()) {
        header("Location: /login");
        exit;
    }
    
    // Giriş yapılmış kullanıcı için içerik
});
```

### Veritabanı Kullanımı:

```php
// PDO ile sorgu
$stmt = $pdo->prepare("SELECT * FROM table WHERE id = ?");
$stmt->execute([$id]);
$result = $stmt->fetch();
```

## 📝 Notlar

- Tüm kullanıcı girdileri `sanitize()` fonksiyonu ile temizlenir
- Şifreler `password_hash()` ile hashlenır
- SQL injection koruması için prepared statements kullanılır
- Session management Auth sınıfı tarafından yönetilir
- Router sınıfı otomatik olarak URL parametrelerini parse eder

## 🐛 Hata Ayıklama

Eğer sayfa yüklenmiyor ise:
1. Apache mod_rewrite modülünün aktif olduğundan emin olun
2. .htaccess dosyalarının doğru yerde olduğunu kontrol edin
3. Veritabanı bağlantı bilgilerini kontrol edin
4. PHP error_log dosyasını kontrol edin

## 📚 Geliştirme Önerileri

- **Controllers Katmanı**: İş mantığını view'lardan ayırmak için controller sınıfları eklenebilir
- **Models Katmanı**: Database işlemlerini soyutlamak için model sınıfları eklenebilir
- **Middleware**: Authentication, CSRF protection için middleware eklenebilir
- **Validation**: Form validation için ayrı bir class oluşturulabilir
- **API Support**: RESTful API endpoints eklenebilir

## 📄 Lisans

Bu proje eğitim amaçlı geliştirilmiştir.

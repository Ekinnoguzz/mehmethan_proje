# Hızlı Başlangıç - Yeni Özellikler

## Veritabanı Kurulumu (ÖNEMLİ!)

Öncelikle aşağıdaki SQL dosyalarını çalıştırın:

```bash
# PowerShell veya CMD'de:
cd "c:\Users\hp\OneDrive\Masaüstü\mehmethan proje\project_management\HEDSS_Project_Root"

# MySQL/MariaDB'ye bağlanın
mysql -u root -p hedss_db

# SQL dosyalarını çalıştırın
source add_password_reset_table.sql;
source add_email_verification.sql;
```

Veya phpMyAdmin'de:
1. `add_password_reset_table.sql` dosyasını açın ve içeriği kopyalayın
2. phpMyAdmin'de SQL sekmesine yapıştırıp çalıştırın
3. `add_email_verification.sql` için aynısını yapın

## Test Etme

### 1. Ana Sayfa - "Tümünü Gör"
- Ana sayfaya gidin: `http://localhost/`
- 3 üniversite göründüğünü doğrulayın
- "Tümünü Gör" butonuna tıklayın
- Tüm üniversitelerin 4 sütunlu grid'de göründüğünü kontrol edin

### 2. Şifre Sıfırlama
- Giriş sayfasına gidin: `http://localhost/login`
- "Şifremi Unuttum" linkine tıklayın
- Kayıtlı e-posta adresinizi girin
- Dönen mesajdaki test linkini kopyalayın (örn: `/reset-password?token=abc123...`)
- O linke gidin ve yeni şifre oluşturun

### 3. Footer
- Herhangi bir sayfada zoom out yapın (Ctrl + Mouse Wheel)
- Footer'ın sayfanın en altında kaldığını doğrulayın

### 4. Yorum - Üniversite Bağlantısı
- Bir üniversite detay sayfasına gidin
- Giriş yapın (eğer yapmadıysanız)
- Yorum formunda "Bu üniversite ile bağlantınız var mı?" sorusunu görün
- Seçeneği seçip yorum yapın

### 5. Logo
- Herhangi bir sayfada logoya tıklayın
- Ana sayfaya yönlendiğinizi doğrulayın

### 6. E-posta Doğrulama
- Yeni bir hesap oluşturun: `http://localhost/register`
- Kayıt sonrası mesajdaki test linkini kopyalayın
- O linke gidin (örn: `/verify-email?token=xyz789...`)
- "E-posta Doğrulandı!" mesajını görün
- Şimdi giriş yapabilirsiniz

## Eklenen Dosyalar

```
HEDSS_Project_Root/
├── add_password_reset_table.sql       ← VERİTABANI (çalıştırın!)
├── add_email_verification.sql         ← VERİTABANI (çalıştırın!)
├── YENI_OZELLIKLER.md                ← Detaylı dokümantasyon
├── HIZLI_BASLANGIC.md                ← Bu dosya
├── views/
│   └── auth/
│       ├── forgot_password.php       ← Şifre sıfırlama isteği
│       ├── reset_password.php        ← Yeni şifre oluşturma
│       └── verify_email.php          ← E-posta doğrulama
```

## Güncellenen Dosyalar

- ✓ `public/index.php` - Yeni route'lar eklendi
- ✓ `core/Auth.php` - Şifre sıfırlama ve e-posta doğrulama metodları
- ✓ `views/home.php` - 3 üniversite + "Tümünü Gör" butonu
- ✓ `views/layout/header.php` - Logo ve flexbox yapısı
- ✓ `views/layout/footer.php` - Sticky footer
- ✓ `views/university/detail.php` - Bağlantı sorusu
- ✓ `views/auth/login.php` - "Şifremi Unuttum" linki

## Önemli Notlar

### E-posta Gönderimi (Test Modu)
Şu an e-postalar gerçekten gönderilmiyor. Test için:
- Token'lar başarı mesajında gösteriliyor
- Doğrudan URL'yi kullanarak test edebilirsiniz

### Üretim İçin
`YENI_OZELLIKLER.md` dosyasındaki "E-posta Yapılandırması" bölümüne bakın.

## Hızlı Komutlar

```sql
-- Tüm kullanıcıları doğrula (test için)
UPDATE users SET email_verified = 1;

-- Kullanıcı şifresini manuel sıfırla
UPDATE users SET password = '$2y$10$...' WHERE email = 'test@example.com';

-- Süresi dolmuş token'ları temizle
DELETE FROM password_resets WHERE expires_at < NOW();
```

## Sorun mu var?

1. **SQL hatası alıyorum**
   - Veritabanı migration'larını çalıştırdınız mı?
   - phpMyAdmin'de tabloları kontrol edin

2. **Giriş yapamıyorum**
   - E-posta doğrulaması aktif, önce e-postanızı doğrulayın
   - Geçici olarak devre dışı bırakmak için:
     ```sql
     UPDATE users SET email_verified = 1 WHERE id = 1;
     ```

3. **Logo gösterilmiyor**
   - `public/images/logo.png` dosyasını kontrol edin
   - Fallback: Logo yoksa "N" harfi gösterilir

## Detaylı Bilgi

Tüm özelliklerin detaylı açıklaması için `YENI_OZELLIKLER.md` dosyasına bakın.

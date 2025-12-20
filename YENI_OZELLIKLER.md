# Yeni Özellikler - Güncelleme Kılavuzu

## Eklenen Özellikler

### 1. Ana Sayfada "Tümünü Gör" Butonu
- Ana sayfada artık sadece ilk 3 üniversite gösteriliyor
- "Tümünü Gör" butonu ile tüm üniversitelerin listelendiği sayfaya yönlendirme
- Üniversite listesi sayfasında 4 sütunlu grid görünümü korunuyor

**Değişiklikler:**
- `views/home.php` - Grid 3 sütun yapıldı, "Tümünü Gör" butonu eklendi
- `public/index.php` - Ana sayfa sorgusu 3 üniversite ile sınırlandı

---

### 2. Şifre Sıfırlama Sistemi
Kullanıcılar şifrelerini unuttuklarında e-posta ile sıfırlama yapabilirler.

**Yeni Dosyalar:**
- `add_password_reset_table.sql` - Veritabanı tablosu
- `views/auth/forgot_password.php` - Şifre sıfırlama isteği sayfası
- `views/auth/reset_password.php` - Yeni şifre oluşturma sayfası

**Özellikler:**
- Token bazlı güvenli sıfırlama
- 1 saat geçerlilik süresi
- Kullanılmış token kontrolü
- Şifre doğrulama

**Kullanım:**
1. Giriş sayfasında "Şifremi Unuttum" linkine tıklayın
2. E-posta adresinizi girin
3. Gelen linke tıklayarak yeni şifre oluşturun

**Veritabanı Kurulumu:**
```sql
-- MySQL/MariaDB'de çalıştırın:
source add_password_reset_table.sql;
```

---

### 3. Sabit Footer (Fixed Bottom)
Footer artık her zaman sayfanın en altında kalıyor, zoom yapılsa bile.

**Değişiklikler:**
- `views/layout/header.php` - Body flexbox yapısı
- `views/layout/footer.php` - margin-top: auto eklendi

**CSS Özellikleri:**
- `body`: `display: flex; flex-direction: column; min-height: 100vh;`
- `main.container`: `flex: 1;`
- `footer`: `margin-top: auto;`

---

### 4. Üniversite Bağlantısı Sorusu
Yorum yaparken kullanıcılara üniversite ile bağlantıları olup olmadığı soruluyor.

**Değişiklik:**
- `views/university/detail.php` - Yorum formuna "Bağlantınız var mı?" seçeneği eklendi

**Seçenekler:**
- ✓ Evet, öğrencisiyim/öğrenciydim
- ✗ Hayır, genel bilgiye göre yorum yapıyorum

---

### 5. Logo ve Ana Sayfa Yönlendirmesi
Başlıkta logo eklendi ve logoya tıklandığında ana sayfaya dönüş sağlanıyor.

**Değişiklikler:**
- `views/layout/header.php` - Logo img etiketi ve link eklendi
- `public/images/logo.png` - Logo dosyası (varolan dosya kullanılıyor)

**Özellikler:**
- Logo hover efekti (scale 1.1)
- Tıklanabilir ana sayfa linki
- Fallback: Logo yüklenemezse "N" harfi gösteriliyor

---

### 6. E-posta Doğrulama Sistemi
Yeni kullanıcılar kayıt olduktan sonra e-postalarını doğrulamaları gerekiyor.

**Yeni Dosyalar:**
- `add_email_verification.sql` - Veritabanı sütunları
- `views/auth/verify_email.php` - E-posta doğrulama sayfası

**Özellikler:**
- Kayıt sonrası otomatik doğrulama token'ı oluşturma
- 24 saat geçerlilik süresi
- Doğrulanmamış kullanıcılar giriş yapamaz
- Doğrulama linkini tekrar gönderme özelliği

**Veritabanı Kurulumu:**
```sql
-- MySQL/MariaDB'de çalıştırın:
source add_email_verification.sql;
```

**İş Akışı:**
1. Kullanıcı kayıt olur
2. Sistem doğrulama token'ı oluşturur
3. E-posta gönderilir (test modunda konsola yazdırılır)
4. Kullanıcı doğrulama linkine tıklar
5. E-posta doğrulanır
6. Artık giriş yapabilir

**API Metodları (`core/Auth.php`):**
- `verifyEmail($token)` - E-posta doğrulama
- `resendVerificationEmail($email)` - Doğrulama e-postasını tekrar gönder

---

## Kurulum Adımları

### 1. Veritabanı Güncellemeleri
```bash
# MySQL/MariaDB'ye bağlanın
mysql -u root -p hedss_db

# SQL dosyalarını çalıştırın
source add_password_reset_table.sql;
source add_email_verification.sql;
```

### 2. Dosya Kontrolü
Aşağıdaki dosyaların oluşturulduğundan emin olun:
- ✓ `add_password_reset_table.sql`
- ✓ `add_email_verification.sql`
- ✓ `views/auth/forgot_password.php`
- ✓ `views/auth/reset_password.php`
- ✓ `views/auth/verify_email.php`

### 3. Test Etme

#### Şifre Sıfırlama Testi:
1. `/forgot-password` sayfasına gidin
2. Kayıtlı bir e-posta girin
3. Dönen mesajdaki test linkini kullanın
4. Yeni şifre oluşturun

#### E-posta Doğrulama Testi:
1. Yeni bir kullanıcı kaydedin
2. Kayıt sonrası mesajdaki test linkini kullanın
3. E-postanızı doğrulayın
4. Giriş yapın

#### Ana Sayfa Testi:
1. Ana sayfada 3 üniversite göründüğünü doğrulayın
2. "Tümünü Gör" butonuna tıklayın
3. Tüm üniversitelerin 4 sütunda göründüğünü kontrol edin

#### Footer Testi:
1. Sayfayı zoom out yapın (%50)
2. Footer'ın hala en altta olduğunu doğrulayın

#### Logo Testi:
1. Logoya tıklayın
2. Ana sayfaya yönlendiğinizi doğrulayın

---

## E-posta Yapılandırması (Üretim İçin)

Test modunda e-postalar gönderilmiyor, bunun yerine token'lar doğrudan döndürülüyor. Üretim ortamında gerçek e-posta göndermek için:

### Auth.php'de mail() fonksiyonunu aktifleştirin:

```php
// Şifre sıfırlama (satır ~223)
mail($email, "Şifre Sıfırlama - Next Uni", 
    "Şifrenizi sıfırlamak için bu linke tıklayın: http://yourdomain.com/reset-password?token=$token\n\n" .
    "Bu link 1 saat geçerlidir.");

// E-posta doğrulama (satır ~60)
mail($email, "E-posta Doğrulama - Next Uni", 
    "E-postanızı doğrulamak için bu linke tıklayın: http://yourdomain.com/verify-email?token=$verificationToken\n\n" .
    "Bu link 24 saat geçerlidir.");

// E-posta tekrar gönderme (satır ~285)
mail($email, "E-posta Doğrulama - Next Uni", 
    "E-postanızı doğrulamak için bu linke tıklayın: http://yourdomain.com/verify-email?token=$verificationToken\n\n" .
    "Bu link 24 saat geçerlidir.");
```

### SMTP Yapılandırması (Önerilen)
PHPMailer kullanarak SMTP ile e-posta gönderin:

```bash
composer require phpmailer/phpmailer
```

```php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'your-email@gmail.com';
$mail->Password = 'your-app-password';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;
$mail->setFrom('noreply@nextuni.com', 'Next Uni');
$mail->addAddress($email);
$mail->Subject = 'E-posta Doğrulama';
$mail->Body = "Doğrulama linki: ...";
$mail->send();
```

---

## Güvenlik Notları

1. **Token Güvenliği**: Tüm token'lar `bin2hex(random_bytes(32))` ile oluşturuluyor
2. **Zaman Aşımı**: 
   - Şifre sıfırlama: 1 saat
   - E-posta doğrulama: 24 saat
3. **Tek Kullanımlık**: Token'lar kullanıldıktan sonra işaretleniyor/siliniyor
4. **SQL Injection**: Tüm sorgular prepared statements kullanıyor
5. **XSS Koruması**: Tüm çıktılar `htmlspecialchars()` ile temizleniyor

---

## Sorun Giderme

### E-posta Doğrulama Çalışmıyor
```sql
-- Mevcut kullanıcıları manuel doğrula (test için)
UPDATE users SET email_verified = 1 WHERE email = 'test@example.com';
```

### Şifre Sıfırlama Token'ı Geçersiz
```sql
-- Süresi dolmuş token'ları temizle
DELETE FROM password_resets WHERE expires_at < NOW();
```

### Logo Gösterilmiyor
Logo dosyası binary olduğu için kod ile değiştirilemez. Mevcut logo dosyasını kullanın veya yeni bir logo yükleyin:
- Konum: `public/images/logo.png`
- Önerilen boyut: 200x200px
- Format: PNG (şeffaf arka plan)

---

## Gelecek İyileştirmeler

- [ ] E-posta şablonları (HTML)
- [ ] Şifre güçlülük göstergesi
- [ ] 2FA (İki faktörlü kimlik doğrulama)
- [ ] Sosyal medya ile giriş
- [ ] Kullanıcı profil sayfası
- [ ] Yorum düzenleme/silme
- [ ] Bildirim sistemi

---

## Destek

Herhangi bir sorunla karşılaşırsanız:
1. Veritabanı migration'larının çalıştığından emin olun
2. PHP hata loglarını kontrol edin
3. Browser console'u kontrol edin
4. Test URL'lerini kullanarak token'ları manuel test edin

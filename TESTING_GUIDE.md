# 🧪 HEDSS Project - Test Rehberi (Enes - CFO)

## 📋 Test Edilecek Özellikler

### 1. ✅ Kullanıcı Kaydı (Register)
**Test Adımları:**
- [ ] Boş form gönderme (tüm alanlar boş)
- [ ] Sadece bazı alanları doldurma
- [ ] Geçersiz e-posta formatı (örn: "test@test")
- [ ] Kısa şifre (6 karakterden az)
- [ ] Şifreler eşleşmiyor
- [ ] Zaten kayıtlı e-posta ile kayıt
- [ ] Başarılı kayıt

**Beklenen Sonuçlar:**
- ✅ Hata mesajları görünmeli
- ✅ Başarılı kayıt sonrası login sayfasına yönlendirme

---

### 2. 🔐 Kullanıcı Girişi (Login)
**Test Adımları:**
- [ ] Boş e-posta/şifre
- [ ] Yanlış e-posta
- [ ] Yanlış şifre
- [ ] Doğru bilgilerle giriş
- [ ] "Beni Hatırla" seçeneği ile giriş
- [ ] Tarayıcıyı kapatıp tekrar açma (Beni Hatırla testi)
- [ ] Banned kullanıcı ile giriş denemesi

**Beklenen Sonuçlar:**
- ✅ Hatalı girişte uyarı
- ✅ Başarılı girişte ana sayfaya yönlendirme
- ✅ "Beni Hatırla" ile otomatik giriş
- ✅ Banned kullanıcı giriş yapamamalı

---

### 3. 🏫 Üniversite Listeleme
**Test Adımları:**
- [ ] Ana sayfada üniversiteler görünüyor mu?
- [ ] Rating (yıldız puanı) doğru gösteriliyor mu?
- [ ] Şehir bilgisi doğru mu?
- [ ] "Devlet" / "Vakıf" etiketi var mı?
- [ ] Tüm üniversiteler yükleniyor mu?

**Beklenen Sonuçlar:**
- ✅ Tüm üniversiteler grid şeklinde listelenmeli
- ✅ Her kart tıklanabilir olmalı

---

### 4. 📄 Üniversite Detay Sayfası
**Test Adımları:**
- [ ] Bir üniversiteye tıklandığında detay sayfası açılıyor mu?
- [ ] Üniversite bilgileri (isim, şehir, açıklama) görünüyor mu?
- [ ] Yorumlar listeleniyor mu?
- [ ] Kullanıcı girişi yaptıysa "Yorum Yap" formu var mı?
- [ ] Kullanıcı giriş yapmadıysa yorum formu gizli mi?

**Beklenen Sonuçlar:**
- ✅ Detay sayfası doğru yüklenmeli
- ✅ Onaylı yorumlar görünmeli

---

### 5. 💬 Yorum Yapma
**Test Adımları:**
- [ ] Giriş yapmadan yorum yapma denemesi
- [ ] Rating vermeden yorum gönderme
- [ ] Boş yorum gönderme
- [ ] Normal yorum gönderme (1-5 yıldız + metin)
- [ ] Aynı üniversiteye birden fazla yorum yapabilme

**Beklenen Sonuçlar:**
- ✅ Giriş yapmadan yorum yapılamamalı
- ✅ Yorum "pending" (beklemede) durumunda olmalı
- ✅ Başarı mesajı görünmeli

---

### 6. 👮 Moderasyon Paneli (Admin)
**Test Adımları:**
- [ ] Normal kullanıcı ile moderasyon sayfasına erişim denemesi
- [ ] Admin ile giriş yapma
- [ ] Bekleyen yorumları görme (`/admin/moderation`)
- [ ] Bir yorumu onaylama
- [ ] Bir yorumu reddetme
- [ ] Onaylanmış yorum üniversite detay sayfasında görünüyor mu?

**Beklenen Sonuçlar:**
- ✅ Sadece admin erişebilmeli
- ✅ Normal kullanıcı 403 Forbidden hatası almalı
- ✅ Onay/red işlemleri çalışmalı

---

### 7. 👥 Kullanıcı Yönetimi (Admin)
**Test Adımları:**
- [ ] `/admin/users` sayfasına erişim
- [ ] Tüm kullanıcılar listeleniyor mu?
- [ ] Bir kullanıcıyı admin yapma
- [ ] Admin'i normal kullanıcıya çevirme
- [ ] Bir kullanıcıyı banlama
- [ ] Banlı kullanıcı giriş yapabiliyor mu?
- [ ] Banı kaldırma

**Beklenen Sonuçlar:**
- ✅ Admin işlemleri çalışmalı
- ✅ Banlı kullanıcı giriş yapamamalı

---

### 8. 🚪 Çıkış (Logout)
**Test Adımları:**
- [ ] "Çıkış Yap" butonuna tıklama
- [ ] Session temizleniyor mu?
- [ ] "Beni Hatırla" cookie'si siliniyor mu?
- [ ] Tekrar giriş yapma gerekiyor mu?

**Beklenen Sonuçlar:**
- ✅ Kullanıcı logout olmalı
- ✅ Ana sayfaya yönlendirilmeli

---

## 🌐 Tarayıcı Uyumluluk Testleri

**Test Edilecek Tarayıcılar:**
- [ ] Google Chrome
- [ ] Mozilla Firefox
- [ ] Microsoft Edge
- [ ] Safari (Mac/iPhone varsa)

**Test Edilecek Özellikler:**
- [ ] Görünüm bozukluğu var mı?
- [ ] CSS doğru yükleniyor mu?
- [ ] Formlar çalışıyor mu?
- [ ] Butonlar tıklanabiliyor mu?

---

## 📱 Mobil Test (Responsive)

**Test Adımları:**
- [ ] Telefon boyutunda ekran (F12 → Responsive mode)
- [ ] Tablet boyutunda ekran
- [ ] Menü düzgün görünüyor mu?
- [ ] Kartlar alt alta mı diziliyor?
- [ ] Butonlar tıklanabilir mi?
- [ ] Formlar mobilde kullanılabilir mi?

---

## 🐛 Bug Raporu Şablonu

Bulduğun hataları bu formatta raporla:

```
🐛 Bug #[numara]
--------------------
📍 Sayfa: [hangi sayfa - örn: /login]
🔍 Adım: [ne yaptın - örn: Boş form gönderdim]
❌ Hata: [ne oldu - örn: Hata mesajı görünmedi]
✅ Beklenen: [ne olmalıydı - örn: "Tüm alanları doldurun" mesajı çıkmalıydı]
🖥️ Tarayıcı: [Chrome / Firefox / Edge]
📸 Ekran Görüntüsü: [varsa ekle]
```

**Örnek:**
```
🐛 Bug #1
--------------------
📍 Sayfa: /register
🔍 Adım: 5 karakterlik şifre ile kayıt oldum
❌ Hata: Kayıt oldu, hata vermedi
✅ Beklenen: "Şifre en az 6 karakter olmalı" hatası çıkmalıydı
🖥️ Tarayıcı: Chrome
```

---

## 📊 Test Sonuç Raporu

Test tamamlandığında bu bölümü doldur:

### Genel Durum
- **Toplam Test:** [X]
- **Başarılı:** [X]
- **Başarısız:** [X]
- **Bulunan Bug Sayısı:** [X]

### Kritik Buglar
1. [Bug açıklaması]
2. [Bug açıklaması]

### Öneriler
1. [İyileştirme önerisi]
2. [İyileştirme önerisi]

---

## 🎯 Test Tamamlama Checklist

### Temel Özellikler
- [ ] Kayıt (Register)
- [ ] Giriş (Login)
- [ ] Çıkış (Logout)
- [ ] Üniversite Listeleme
- [ ] Üniversite Detay
- [ ] Yorum Yapma
- [ ] Moderasyon (Admin)
- [ ] Kullanıcı Yönetimi (Admin)

### Ek Testler
- [ ] Tarayıcı Uyumluluk
- [ ] Mobil Responsive
- [ ] "Beni Hatırla" Özelliği
- [ ] Ban Sistemi
- [ ] Güvenlik (SQL Injection, XSS)

---

**Test Tarihi:** 17 Aralık 2025  
**Tester:** Enes (CFO)  
**Proje:** HEDSS - Higher Education Decision Support System

**Not:** Her test senaryosunu tamamladıktan sonra [ ] işaretini [x] yap!

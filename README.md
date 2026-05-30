# 📦 CargoTrack - Kurumsal Lojistik ve Güvenli Kargo Takip Otomasyonu

CargoTrack, modern lojistik süreçlerini optimize etmek, veri bütünlüğünü korumak ve siber güvenlik açıklarını minimuma indirmek amacıyla geliştirilmiş **PHP, MySQL ve Bootstrap 5** tabanlı bir web otomasyon sistemidir. Proje, hem yönetici (Admin) hem de müşteri (Customer) panelleriyle uçtan uca bir kargo yönetim döngüsü sunar.

---

## 🛡️ Öne Çıkan Siber Güvenlik ve Mimari Özellikler

Proje geliştirilirken akademik ve sektörel siber güvenlik standartları (OWASP Top 10) göz önünde bulundurulmuştur:

* **Kriptografik Şifreleme (Bcrypt):** Kullanıcı şifreleri veritabanında asla düz metin (plain-text) olarak tutulmaz. Siber güvenlik standartlarına uygun olarak `password_hash()` fonksiyonu ve **BCRYPT** algoritmasıyla güçlü bir şekilde kriptolanır.
* **Soft Delete (Mantıksal Silme) Mimarisi:** Veritabanında veri kaybını önlemek amacıyla müşteriler silindiğinde fiziksel satır yok edilmez; `is_active = 0` bayrağı ile pasifleştirilir. 
* **Akıllı Döngüsel Kayıt Algoritması:** Silinmiş (pasif) durumdaki bir kullanıcı aynı e-posta adresiyle tekrar kayıt olmaya çalıştığında, sistem çakışma yaratmaz; eski pasif kaydı siber güvenlik süzgecinden geçirerek yeni şifreyle yeniden aktifleştirir (`Re-activation`).
* **İki Aşamalı Güvenli Şifre Sıfırlama:** Canlı sunumda mail sunucusu gecikmelerini önlemek adına; siber korsanların deneme-yanılma yapmasını engelleyen, e-posta ve ad-soyad tam eşleşmesine dayalı **Güvenli Sorulu Şifre Yenileme Geçidi** entegre edilmiştir.
* **SQL Injection ve Veri Temizliği Koruması:** Arama ve giriş alanlarından gelebilecek zararlı karakterleri engellemek için `LOWER(trim(...))` ve `htmlspecialchars()` filtreleri kullanılarak veri tutarlılığı maksimuma çıkarılmıştır.

---

## 🚀 Fonksiyonel Modüller

1. **Güvenli Giriş & Dinamik Rol Yönetimi:** Kullanıcılar rollerine (`admin` veya `customer`) göre otomatik olarak kendi panellerine yönlendirilir. Yetkisiz panellere erişim engellenmiştir.
2. **Otomatik Takip Kodu Üreticisi:** Sisteme eklenen her kargo için çakışma riski olmayan `CT-XXXXXX` formatında benzersiz takip kodları üretilir.
3. **Lojistik Barkod Fişi & Otomatik Yazdırma:** Admin panelinde tek tıkla kargoya ait kurumsal dağıtım etiketi (sahte barkod çizgileri, alıcı ismi, tarih ve açık adres içeren pop-up ekranı) tarayıcı üzerinden otomatik olarak yazıcıya gönderilebilir.
4. **Dinamik Kargo Durum Yönetimi:** Kargonun yolculuğu (Hazırlanıyor, Yolda, Dağıtımda, Teslim Edildi) admin tarafından anlık güncellenir ve müşteri panelinde anında renkli badge'ler ile listelenir.

---

## 🛠️ Kurulum ve Çalıştırma

1. Bu depoyu (repository) klonlayın veya ZIP olarak indirin.
2. Klasörü `C:/xampp/htdocs/cargotrack_system` dizinine taşıyın.
3. `localhost/phpmyadmin` paneline girerek **`cargo_db`** adında bir veritabanı oluşturun.
4. Proje klasöründeki SQL dosyasını içeri aktarın (Import).
5. Tarayıcınızdan `localhost/cargotrack_system/login.php` adresine giderek sistemi çalıştırın.
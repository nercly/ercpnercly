# Arterion ERP + CRM Teknik Dokümantasyon

## 1. Mimari Genel Bakış
Sistem, PHP 8.x üzerinde koşan, modüler bir MVC (Model-View-Controller) mimarisiyle tasarlanmıştır.

### Core Katmanı:
- **Router:** URL yönetimi ve Yetkilendirme (Auth) kontrolü.
- **Controller:** Base controller, view yükleme ve JSON API desteği.
- **Database:** PDO tabanlı güvenli veritabanı bağlantı sınıfı.

## 2. Modüller
- **CRM:** Müşteri 360° görünümü ve iletişim yönetimi.
- **Satış:** Tekliften siparişe tam döngü.
- **Finans:** Gelir/Gider, Fatura ve Sanal POS entegrasyonu (Mock).
- **Stok:** Varyantlı ürün yönetimi ve depo takibi.
- **İK:** İzin ve Bordro yönetimi.
- **Lojistik:** Sipariş kargo takip sistemi.
- **BI:** İş zekası grafikleri ve AI trend tahmini (Mock).

## 3. Güvenlik
- **CSRF:** Tüm POST isteklerinde token doğrulaması.
- **SQLi:** PDO Prepared Statements ile tam koruma.
- **Auth:** Rol tabanlı (Admin, Manager, Staff, Customer) yetkilendirme.
- **XSS:** Dinamik içerik filtreleme.

## 4. API Endpoints
- `GET /api/customers`: Müşteri listesi.
- `GET /api/products`: Ürün listesi.
- `GET /api/invoices`: Fatura listesi.
- `GET /api/dashboard_stats`: Dashboard istatistikleri.

## 5. Kurulum
1. `App/Config/config.php` içindeki DB ayarlarını düzenleyin.
2. `database/schema.sql` dosyasını içe aktarın.
3. Root dizini web sunucunuza (Apache/Nginx) yönlendirin.

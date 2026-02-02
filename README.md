# Arterion ERP + CRM System

Kurumsal seviyede, modüler ve ölçeklenebilir ERP + CRM sistemi.

## Mimari
- **Backend:** PHP (OOP, MVC tabanlı)
- **Veritabanı:** MySQL (PDO)
- **Frontend:** Bootstrap 5 (Dark Theme)
- **API:** RESTful JSON endpoints

## Klasör Yapısı
- `app/`: Uygulama çekirdeği (Controllers, Models, Core, Config)
- `public/`: Web kök dizini (index.php, assets)
- `views/`: Arayüz dosyaları
- `database/`: Veritabanı şeması

## Kurulum
1. `database/schema.sql` dosyasını MySQL veritabanınızda içe aktarın.
2. `app/Config/config.php` dosyasındaki veritabanı bilgilerini güncelleyin.
3. Web sunucunuzun root dizinini `public/` klasörüne yönlendirin veya root'taki `.htaccess` dosyasını kullanın.

## Özellikler
- **CRM:** Müşteri yönetimi (Bireysel/Kurumsal).
- **Finans:** Gelir/Gider takibi, Fatura yönetimi, E-Fatura mock.
- **Stok:** Ürün ve kategori yönetimi, kritik stok uyarıları.
- **Satış:** Teklif oluşturma ve durum takibi.
- **Proje:** Proje ve görev yönetimi.
- **API:** Tüm modüller için JSON çıktı desteği.
- **Dark Theme:** Modern ve şık karanlık tema.

# GrapesJS Sayfa Oluşturucu

Bu proje, "Satır Arası" kitap tanıtım ve satış sitesinin ön yüzünü sürükle-bırak mantığıyla dinamik olarak düzenlemeyi sağlayan GrapesJS tabanlı bir Sayfa Oluşturucu içermektedir. 

Proje tamamen **Dockerize** edilmiştir. Yerel bir sunucuya ihtiyaç duymadan, bağımsız konteynerler üzerinde tek komutla çalışacak şekilde yapılandırılmıştır.

---

## Kullanılan Teknolojiler
* **Frontend:** HTML5, CSS3, JavaScript, GrapesJS 
* **Backend:** PHP 8.2 
* **Veritabanı:** MySQL 8.0
* **DevOps & Ortam:** Docker, Docker Compose

---

## Dosya Yapısı
* `builder.php` : GrapesJS editörünün çalıştığı, sürükle-bırak tasarım ekranı.
* `api_kaydet.php` : Editörden gelen JSON verilerini çözümleyip hem dosya sistemine hem de MySQL veritabanına (`grape` -> `tasarimlar` tablosu) kaydeden API dosyası.
* `guncel_index.html` : Düzenleyici üzerinden kaydedilen tasarımın fiziksel HTML çıktısı.
* `Dockerfile` & `docker-compose.yml` : Web sunucusunu ve veritabanını izole bir ağda ayağa kaldıran yapılandırma dosyaları.
* `index.html` & `style.css` : Sitenin orijinal şablon ve stil dosyaları.

---

##  Kurulum ve Çalıştırma Rehberi

Projeyi bilgisayarınızda çalıştırmak için sisteminizde **Docker** ve **Docker Desktop**'ın kurulu ve çalışır durumda olması gerekmektedir.

### 1. Projeyi Ayağa Kaldırma
Terminali (veya komut satırını) projenin bulunduğu dizinde açın ve aşağıdaki komutu çalıştırın:

```bash
docker-compose up -d --build
```

### 2. Sitelere Erişim (Tarayıcı Üzerinden)
Sistem ayağa kalktıktan sonra aşağıdaki adreslerden projeye ulaşabilirsiniz:
* Ana Sayfa: http://localhost:8080/
* Sayfa Düzenleyici (Builder): http://localhost:8080/builder.php

 ÖNEMLİ BİLGİ: Sisteme ilk kez "up" komutu verildiğinde, MySQL veritabanının arka planda tamamen hazır hale gelmesi ve bağlantı kabul etmesi yaklaşık 30 saniye sürebilir. builder.php üzerinden hemen "Kaydet" işlemi yapıldığında "Connection refused" hatası alınırsa, lütfen 30 saniye bekleyip sayfayı yenileyerek tekrar deneyiniz.

## Veritabanı Yönetimi ve Erişim
Veritabanı işlemleri, Docker ağı içindeki grape_db konteynerinde yürütülmektedir. Sayfa oluşturucudan kaydedilen tasarımlar, otomatik olarak oluşturulan grape veritabanındaki tasarimlar tablosuna INSERT edilmektedir.
Yerel bilgisayarınızdaki herhangi bir veritabanı yönetim aracı (HeidiSQL, DBeaver, MySQL Workbench vb.) ile veritabanını incelemek isterseniz aşağıdaki bağlantı bilgilerini kullanabilirsiniz:

* Sunucu (Host / IP): 127.0.0.1 veya localhost
* Kullanıcı (User): root
* Şifre (Password): root
* Port: 3308 
* Veritabanı Adı: grape

## Sistemi Kapatma ve Temizleme
Projeyi durdurmak ve oluşturulan ağları temizlemek için terminalde şu komutu kullanabilirsiniz:
```bash
docker-compose down
```

**Geliştirici :** Meleksu YAĞCI

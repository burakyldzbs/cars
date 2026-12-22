# Cars Auction – DevOps Edition

## 🇬🇧 English

### Project Description

Cars Auction is a Laravel-based vehicle auction API developed as part of a university DevOps project.

The project demonstrates how a web application can be containerized with Docker, tested automatically using GitHub Actions, and monitored using Prometheus and Grafana.

### Technologies Used

- **Backend:** PHP 8.4, Laravel 13
- **Database:** MySQL 8.4
- **Containerization:** Docker, Docker Compose
- **CI:** GitHub Actions
- **Monitoring:** Prometheus
- **Visualization:** Grafana
- **Testing:** PHPUnit

### Features

- List available cars.
- List vehicle auctions.
- View auction details.
- Submit bids on active auctions.
- Monitor application and database health.
- Collect HTTP request and response time metrics.
- Visualize application metrics with Grafana.
- Automatically run tests and build Docker images with GitHub Actions.

### API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/cars` | List all cars |
| GET | `/api/auctions` | List all auctions |
| GET | `/api/auctions/{id}` | View auction details |
| POST | `/api/auctions/{id}/bids` | Submit a bid |
| GET | `/health` | Check application and database health |
| GET | `/metrics` | Expose Prometheus metrics |

### Installation and Setup

**Requirements:**
- Docker Desktop
- Git

**1. Clone the repository**

```bash
git clone https://github.com/burakyldzbs/cars.git
cd cars
```

**2. Configure environment variables**

Create your environment file:

```bash
cp .env.example .env
```

Make sure the `APP_KEY` variable is configured in the root `.env` file.

**3. Start Docker services**

```bash
docker compose up -d --build
```

**4. Run database migrations**

```bash
docker compose exec app php artisan migrate --force
```

**5. Access the application**

- Laravel API: http://localhost:8000
- Prometheus: http://localhost:9090
- Grafana: http://localhost:3000

### Monitoring

Prometheus collects metrics from the Laravel `/metrics` endpoint every 5 seconds.

The collected metrics include:

- Application status
- Total HTTP requests
- HTTP requests grouped by status code
- Total response time
- Last request response time

Grafana uses Prometheus as its data source to visualize application performance.

**Dashboard:** Cars Auction Monitoring

Dashboard panels:
- HTTP Request Count
- Response Time

### GitHub Actions – Continuous Integration

The CI pipeline is defined in `.github/workflows/ci.yml`.

It is automatically triggered when code is pushed to the `main` branch or when a pull request targets `main`.

Pipeline steps:

1. Check out the source code.
2. Set up PHP.
3. Install Composer dependencies.
4. Prepare the Laravel testing environment.
5. Run automated tests.
6. Build the Docker image.

### Running Tests

Run tests inside the Docker container:

```bash
docker compose exec app php artisan test
```

SQLite is used as the database in the GitHub Actions testing environment.

### Stopping Docker Services

```bash
docker compose down
```

### Project Objective

The objective of this project is to demonstrate the packaging, automated testing, continuous integration, and monitoring of a Laravel API application using modern DevOps tools.

### License

This project was developed for educational purposes.

---

## 🇹🇷 Türkçe

### Proje Açıklaması

Cars Auction, üniversite DevOps dersi kapsamında geliştirilen Laravel tabanlı bir araç açık artırma API projesidir.

Proje; bir web uygulamasının Docker ile container haline getirilmesini, GitHub Actions ile otomatik test edilmesini ve Prometheus ile Grafana kullanılarak izlenmesini göstermektedir.

### Kullanılan Teknolojiler

- **Backend:** PHP 8.4, Laravel 13
- **Veritabanı:** MySQL 8.4
- **Containerization:** Docker, Docker Compose
- **CI:** GitHub Actions
- **Monitoring:** Prometheus
- **Görselleştirme:** Grafana
- **Test:** PHPUnit

### Özellikler

- Araçları listeleme.
- Araç açık artırmalarını listeleme.
- Açık artırma detaylarını görüntüleme.
- Aktif açık artırmalara teklif verme.
- Uygulama ve veritabanı sağlık kontrolü.
- HTTP istek ve yanıt süresi metriklerini toplama.
- Grafana ile uygulama metriklerini görselleştirme.
- GitHub Actions ile otomatik test ve Docker imajı oluşturma.

### API Endpoint'leri

| Method | Endpoint | Açıklama |
|---|---|---|
| GET | `/api/cars` | Tüm araçları listeler |
| GET | `/api/auctions` | Tüm açık artırmaları listeler |
| GET | `/api/auctions/{id}` | Açık artırma detaylarını gösterir |
| POST | `/api/auctions/{id}/bids` | Teklif gönderir |
| GET | `/health` | Uygulama ve veritabanı sağlığını kontrol eder |
| GET | `/metrics` | Prometheus metriklerini sunar |

### Kurulum ve Çalıştırma

**Gereksinimler:**
- Docker Desktop
- Git

**1. Projeyi klonlayın**

```bash
git clone https://github.com/burakyldzbs/cars.git
cd cars
```

**2. Ortam değişkenlerini hazırlayın**

```bash
cp .env.example .env
```

Projenin kök dizinindeki `.env` dosyasında `APP_KEY` değişkeninin tanımlı olduğundan emin olun.

**3. Docker servislerini başlatın**

```bash
docker compose up -d --build
```

**4. Veritabanı migration işlemini çalıştırın**

```bash
docker compose exec app php artisan migrate --force
```

**5. Uygulamaya erişin**

- Laravel API: http://localhost:8000
- Prometheus: http://localhost:9090
- Grafana: http://localhost:3000

### Monitoring (İzleme)

Prometheus, Laravel uygulamasının `/metrics` endpoint'inden her 5 saniyede bir metrik toplar.

Toplanan metrikler:

- Uygulama durumu
- Toplam HTTP istek sayısı
- HTTP durum kodlarına göre istek sayıları
- Toplam yanıt süresi
- Son isteğin yanıt süresi

Grafana, Prometheus'u veri kaynağı olarak kullanarak uygulama performansını görselleştirir.

**Dashboard:** Cars Auction Monitoring

Dashboard panelleri:
- HTTP Request Count
- Response Time

### GitHub Actions – Continuous Integration

CI pipeline yapılandırması `.github/workflows/ci.yml` dosyasında bulunmaktadır.

`main` branch'ine kod gönderildiğinde veya `main` branch'ini hedefleyen bir pull request açıldığında otomatik olarak çalışır.

Pipeline adımları:

1. Kaynak kodları GitHub'dan alır.
2. PHP ortamını hazırlar.
3. Composer bağımlılıklarını yükler.
4. Laravel test ortamını hazırlar.
5. Otomatik testleri çalıştırır.
6. Docker imajını oluşturur.

### Testleri Çalıştırma

Docker container içerisinde testleri çalıştırmak için:

```bash
docker compose exec app php artisan test
```

GitHub Actions test ortamında veritabanı olarak SQLite kullanılmaktadır.

### Docker Servislerini Durdurma

```bash
docker compose down
```

### Projenin Amacı

Bu projenin amacı, modern DevOps araçlarını kullanarak Laravel API uygulamasının paketlenmesini, otomatik test edilmesini, sürekli entegrasyonunu ve izlenmesini göstermektir.

### Lisans

Bu proje eğitim amacıyla geliştirilmiştir.
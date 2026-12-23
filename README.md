# Cars Auction – DevOps Edition

A Laravel-based vehicle auction API developed as part of the ESOF401 Software Deployment and Maintenance course project.

The project demonstrates containerization, automated testing, continuous integration, and application monitoring using modern DevOps tools.

---

# English Documentation

## 1. Project Overview

Cars Auction is a RESTful API that allows users to browse vehicles, view active auctions, and submit bids.

The project demonstrates how a Laravel application can be packaged with Docker, tested automatically using GitHub Actions, and monitored using Prometheus and Grafana.

## 2. Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.4 | Backend programming language |
| Laravel 13 | Application framework |
| MySQL 8.4 | Relational database |
| Docker | Application containerization |
| Docker Compose | Multi-container management |
| GitHub Actions | Continuous Integration (CI) |
| Prometheus | Metrics collection |
| Grafana | Metrics visualization |
| PHPUnit | Automated testing |

## 3. Features

- List available vehicles.
- List vehicle auctions.
- View individual auction details.
- Submit bids on active auctions.
- Validate bid amounts.
- Check application and database health.
- Collect HTTP request and response time metrics.
- Visualize application performance through Grafana.
- Automatically execute tests and build Docker images through GitHub Actions.
- Generate demo data using Laravel database seeders.

## 4. API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/cars` | List all vehicles |
| GET | `/api/auctions` | List all auctions |
| GET | `/api/auctions/{id}` | View auction details |
| POST | `/api/auctions/{id}/bids` | Submit a bid |
| GET | `/health` | Check application and database health |
| GET | `/metrics` | Expose Prometheus metrics |

## 5. Installation and Setup

### Requirements

- Git
- Docker Desktop
- Docker Compose

### Step 1 – Clone the repository

```bash
git clone https://github.com/burakyldzbs/cars.git
cd cars
```

### Step 2 – Configure environment variables

Create the environment file:

```bash
copy .env.example .env
```

Open the `.env` file and configure the following variables:

- `APP_KEY`
- `MYSQL_APP_PASSWORD`
- `MYSQL_ROOT_PASSWORD`

Set secure local development passwords for the MySQL variables.

To generate an application key using Docker, first build the application image:

```bash
docker compose build app
```

Then generate a key:

```bash
docker compose run --rm --no-deps app php artisan key:generate --show
```

Copy the generated key into the `APP_KEY` variable in your `.env` file.

Do not commit your `.env` file or real passwords to GitHub.

### Step 3 – Start Docker services

```bash
docker compose up -d --build
```

This starts the following services:

- Laravel application
- MySQL database
- Prometheus
- Grafana

### Step 4 – Run database migrations

```bash
docker compose exec app php artisan migrate --force
```

### Step 5 – Generate demo data

```bash
docker compose exec app php artisan db:seed
```

The database seeder creates:

- One demo user
- Two sample vehicles
- Two active auctions

The seeder uses `firstOrCreate()` to prevent duplicate records when executed multiple times.

### Step 6 – Access the services

| Service | URL |
|---|---|
| Laravel API | http://localhost:8000 |
| Application Health | http://localhost:8000/health |
| Prometheus Metrics | http://localhost:8000/metrics |
| Prometheus UI | http://localhost:9090 |
| Grafana Dashboard | http://localhost:3000 |

## 6. Demo Account

A demo user is created by the database seeder.

| Field | Value |
|---|---|
| Email | demo@example.com |
| Password | password123 |

These credentials are intended for local demonstration only. Do not use them in a production environment.

## 7. Monitoring with Prometheus and Grafana

Prometheus collects application metrics from the Laravel `/metrics` endpoint every 5 seconds.

The Prometheus configuration is located at:

`prometheus/prometheus.yml`

The application metrics include:

- Total HTTP requests
- HTTP requests grouped by status code
- Response time information
- Application availability

Grafana uses Prometheus as its data source to visualize application performance.

The dashboard is provisioned automatically from:

- `grafana/dashboards/`
- `grafana/provisioning/dashboards/`
- `grafana/provisioning/datasources/`

### Grafana Dashboard

Dashboard name: **Cars Auction Monitoring**

The dashboard contains three panels:

1. **HTTP Request Count:** Displays the total number of HTTP requests.
2. **Response Time:** Displays the latest recorded HTTP response time.
3. **HTTP Requests by Status Code:** Displays requests grouped by HTTP status codes.

## 8. Continuous Integration with GitHub Actions

The CI pipeline is configured in:

`.github/workflows/ci.yml`

The workflow is triggered when code is pushed to the `main` branch or when a pull request targets `main`.

### Pipeline Steps

1. Check out the source code.
2. Set up PHP 8.4.
3. Install Composer dependencies.
4. Prepare the Laravel testing environment.
5. Run automated tests.
6. Build the Docker image.

The pipeline verifies that the application tests pass and that the Docker image can be built successfully.

SQLite is used as the database in the GitHub Actions testing environment.

## 9. Running Automated Tests

To run tests inside the application container:

```bash
docker compose exec app php artisan test
```

The tests verify application functionality, including the health endpoint.

## 10. Stopping Docker Services

To stop the running services:

```bash
docker compose down
```

This command preserves the named MySQL data volume.

To remove the database volume as well, use:

```bash
docker compose down -v
```

**Warning:** The second command permanently removes the stored MySQL data.

## 11. Project Objective

The objective of this project is to demonstrate the complete workflow of packaging, testing, deploying, and monitoring a Laravel API application using Docker, GitHub Actions, Prometheus, and Grafana.

## 12. License

This project was developed for educational purposes as part of the Software Deployment and Maintenance course.
---

# Türkçe Dokümantasyon

## 1. Proje Hakkında

Cars Auction, kullanıcıların araçları listeleyebildiği, açık artırmaları görüntüleyebildiği ve teklif verebildiği Laravel tabanlı bir RESTful API projesidir.

Proje, bir Laravel uygulamasının Docker ile paketlenmesini, GitHub Actions kullanılarak otomatik test edilmesini ve Prometheus ile Grafana üzerinden izlenmesini göstermektedir.

## 2. Kullanılan Teknolojiler

| Teknoloji | Kullanım Amacı |
|---|---|
| PHP 8.4 | Backend programlama dili |
| Laravel 13 | Uygulama çatısı |
| MySQL 8.4 | İlişkisel veritabanı |
| Docker | Uygulamanın container haline getirilmesi |
| Docker Compose | Birden fazla container'ın yönetimi |
| GitHub Actions | Sürekli Entegrasyon (CI) |
| Prometheus | Metrik toplama |
| Grafana | Metriklerin görselleştirilmesi |
| PHPUnit | Otomatik test |

## 3. Özellikler

- Araçları listeleme.
- Açık artırmaları listeleme.
- Açık artırma detaylarını görüntüleme.
- Aktif açık artırmalara teklif verme.
- Teklif tutarlarını doğrulama.
- Uygulama ve veritabanı sağlık kontrolü.
- HTTP istek ve yanıt süresi metriklerini toplama.
- Grafana üzerinden uygulama performansını izleme.
- GitHub Actions ile otomatik test ve Docker imajı oluşturma.
- Laravel Seeder ile örnek veriler oluşturma.

## 4. API Endpoint'leri

| Method | Endpoint | Açıklama |
|---|---|---|
| GET | `/api/cars` | Tüm araçları listeler |
| GET | `/api/auctions` | Tüm açık artırmaları listeler |
| GET | `/api/auctions/{id}` | Açık artırma detaylarını gösterir |
| POST | `/api/auctions/{id}/bids` | Açık artırmaya teklif gönderir |
| GET | `/health` | Uygulama ve veritabanı sağlığını kontrol eder |
| GET | `/metrics` | Prometheus metriklerini sunar |

## 5. Kurulum ve Çalıştırma

### Gereksinimler

- Git
- Docker Desktop
- Docker Compose

### Adım 1 – Projeyi klonlama

```bash
git clone https://github.com/burakyldzbs/cars.git
cd cars
```

### Adım 2 – Ortam değişkenlerini yapılandırma

`.env` dosyasını oluşturun:

```bash
copy .env.example .env
```

Oluşturulan `.env` dosyasını açarak aşağıdaki değişkenleri yapılandırın:

- `APP_KEY`
- `MYSQL_APP_PASSWORD`
- `MYSQL_ROOT_PASSWORD`

MySQL değişkenleri için güvenli yerel geliştirme şifreleri belirleyin.

Docker kullanarak uygulama anahtarı oluşturmak için önce uygulama imajını derleyin:

```bash
docker compose build app
```

Ardından anahtarı oluşturun:

```bash
docker compose run --rm --no-deps app php artisan key:generate --show
```

Oluşturulan anahtarı `.env` dosyasındaki `APP_KEY` değişkenine ekleyin.

Gerçek şifrelerinizi ve `.env` dosyanızı GitHub'a göndermeyin.

### Adım 3 – Docker servislerini başlatma

```bash
docker compose up -d --build
```

Bu komut aşağıdaki servisleri başlatır:

- Laravel uygulaması
- MySQL veritabanı
- Prometheus
- Grafana

### Adım 4 – Veritabanı migration işlemi

```bash
docker compose exec app php artisan migrate --force
```

### Adım 5 – Örnek verileri oluşturma

```bash
docker compose exec app php artisan db:seed
```

Seeder aşağıdaki örnek verileri oluşturur:

- Bir demo kullanıcı
- İki örnek araç
- İki aktif açık artırma

Seeder içerisinde kullanılan `firstOrCreate()` metodu, komut tekrar çalıştırıldığında mükerrer kayıt oluşmasını önler.

### Adım 6 – Servislere erişim

| Servis | Adres |
|---|---|
| Laravel API | http://localhost:8000 |
| Uygulama Sağlık Kontrolü | http://localhost:8000/health |
| Prometheus Metrikleri | http://localhost:8000/metrics |
| Prometheus Arayüzü | http://localhost:9090 |
| Grafana Dashboard | http://localhost:3000 |

## 6. Demo Hesabı

Veritabanı Seeder'ı tarafından bir demo kullanıcı oluşturulur.

| Alan | Değer |
|---|---|
| E-posta | demo@example.com |
| Şifre | password123 |

Bu bilgiler yalnızca yerel demo amacıyla kullanılmalıdır. Gerçek bir üretim ortamında kullanılmamalıdır.

## 7. Prometheus ve Grafana ile İzleme

Prometheus, Laravel uygulamasının `/metrics` endpoint'inden her 5 saniyede bir metrik toplar.

Prometheus yapılandırma dosyası:

`prometheus/prometheus.yml`

Toplanan metrikler:

- Toplam HTTP istek sayısı
- HTTP durum kodlarına göre istek sayıları
- Yanıt süresi bilgileri
- Uygulamanın erişilebilirlik durumu

Grafana, Prometheus'u veri kaynağı olarak kullanarak uygulama performansını görselleştirir.

Dashboard yapılandırmaları aşağıdaki klasörlerden otomatik olarak yüklenir:

- `grafana/dashboards/`
- `grafana/provisioning/dashboards/`
- `grafana/provisioning/datasources/`

### Grafana Dashboard

Dashboard adı: **Cars Auction Monitoring**

Dashboard üç panelden oluşmaktadır:

1. **HTTP Request Count:** Toplam HTTP istek sayısını gösterir.
2. **Response Time:** Son kaydedilen HTTP yanıt süresini gösterir.
3. **HTTP Requests by Status Code:** HTTP isteklerini durum kodlarına göre gösterir.

## 8. GitHub Actions ile Sürekli Entegrasyon

CI pipeline yapılandırması şu dosyada bulunmaktadır:

`.github/workflows/ci.yml`

Kod `main` branch'ine gönderildiğinde veya `main` branch'ini hedefleyen bir Pull Request oluşturulduğunda pipeline otomatik olarak çalışır.

### Pipeline Adımları

1. Kaynak kodları GitHub üzerinden alır.
2. PHP 8.4 ortamını hazırlar.
3. Composer bağımlılıklarını yükler.
4. Laravel test ortamını hazırlar.
5. Otomatik testleri çalıştırır.
6. Docker imajını oluşturur.

Pipeline, uygulama testlerinin başarılı olduğunu ve Docker imajının hatasız oluşturulabildiğini kontrol eder.

GitHub Actions test ortamında veritabanı olarak SQLite kullanılmaktadır.

## 9. Otomatik Testleri Çalıştırma

Uygulama container'ı içerisinde testleri çalıştırmak için:

```bash
docker compose exec app php artisan test
```

Testler, sağlık kontrolü endpoint'i de dahil olmak üzere uygulamanın işlevlerini doğrular.

## 10. Docker Servislerini Durdurma

Çalışan servisleri durdurmak için:

```bash
docker compose down
```

Bu komut MySQL verilerinin saklandığı named volume'u korur.

Veritabanı volume'unu da silmek için:

```bash
docker compose down -v
```

**Uyarı:** İkinci komut saklanan MySQL verilerini kalıcı olarak siler.

## 11. Projenin Amacı

Bu projenin amacı Docker, GitHub Actions, Prometheus ve Grafana kullanarak Laravel tabanlı bir API uygulamasının paketlenmesi, test edilmesi, dağıtılması ve izlenmesi süreçlerini göstermektir.

## 12. Lisans

Bu proje, Yazılım Dağıtımı ve Bakımı dersi kapsamında eğitim amacıyla geliştirilmiştir.
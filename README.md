# Car Booking Module

Модуль для административной части корпоративного сайта, предназначенный для управления служебными поездками сотрудников.  
Система предоставляет API для получения списка доступных автомобилей на запланированное время поездки.  
Каждый сотрудник видит только те автомобили, которые соответствуют категории комфорта, доступной его должности.

## Установка и запуск

```bash
git clone https://github.com/gilman1013-tech/car-booking-module.git
cd car-booking
composer install
cp .env.example .env
php artisan key:generate


Настройка файла .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=car_booking
DB_USERNAME=root
DB_PASSWORD=

Миграции и тестовые данные
php artisan migrate:fresh --seed

Запуск проекта
php artisan serve

Открыть в браузере: http://127.0.0.1:8000/api/available-cars?start=2025-11-01T10:00:00&end=2025-11-01T14:00:00


Разработчик: Гилман Г.  
Email: gilman1013tech@gmail.com  




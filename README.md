# Мини СРМ

## Запуск проекта

1) Установить docker и docker-compose последней версии;
2) Клонировать проект;
3) Открыть в терминале директорию проекта;
4) Запустить в терминале команду "docker-compose up -d --build" (только в первый раз);
5) В следующий раз при запуске проекта в docker можно запускать командой "docker-compose up -d", чтобы заново не собирать контейнеры;
6) Запустить в терминале команду "docker-compose run --rm app composer install" чтобы стянуть зависимости;
7) Настроить env файл по инстрикции ниже;
8) Запустить в терминале команду "docker-compose exec app php artisan migrate:fresh --seed" чтобы создать
9) Запустить в терминале команду "docker-compose exec app php artisan key:generate" чтобы создать

## Настройка env
1) Создать файл .env;
2) Скопировать содержимое файла .env.example;


# Как правильно запускать команды?
- `docker-compose run --rm app composer install`
- `docker-compose exec app php artisan migrate:fresh --seed`


URL	Назначение	Доступ
http://localhost:8190/	Главная страница	Публичный
http://localhost:8190/login	Страница входа	Публичный
http://localhost:8190/widget	Виджет формы	Публичный
http://localhost:8190/widget/embed	Embed виджет	Публичный
http://localhost:8190/iframe-test	Тест iframe	Публичный

Админ панель
http://localhost:8190/admin/tickets	Управление тикетами	admin, manager
http://localhost:8190/admin/settings	Настройки системы	admin
http://localhost:8190/manager/dashboard	Панель менеджера	manager

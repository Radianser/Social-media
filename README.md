## Социальная сеть

Технологии: Laravel, Vue, Tailwind CSS, MySQL
Ссылка на сайт: https://fewphrases.ru/

## Варианты запуска
<h2>1: Docker (Рекомендуется для Mac/Linux)</h2>
<p>Этот способ подходит для большинства пользователей. Он автоматически поднимает Nginx, PHP 8.2, MySQL, Redis и собирает фронтенд.</p>
<p>Требования: Установленный Docker Desktop.</p>

1. Скопируйте репозиторий
- git clone https://github.com/Radianser/Social-media.git
- cd Social-media

2. Создайте файл .env из примера:
- cp .env.example .env

3. Запустите контейнеры:
- docker-compose up -d --build

4. Установите зависимости и сгенерируйте ключ (внутри контейнера):
- docker-compose exec app composer install
- docker-compose exec app php artisan key:generate
- docker-compose exec app php artisan migrate
- docker-compose exec app php artisan storage:link
- docker-compose exec app php artisan optimize:clear

5. Соберите фронтенд:
- docker-compose exec node npm install
- docker-compose exec node npm run build

Приложение доступно по адресу: http://localhost:8080

<p>Для пользователей Windows: Из-за особенностей работы Docker на Windows (чтение файлов из bind mount) проект может работать медленно. Рекомендуется использовать WSL2 или перейти к Варианту 2.</p>

<h2>2: Нативная установка для Windows (XAMPP)</h2>
<p>Если вы работаете на Windows и хотите максимальную скорость без Docker, используйте эту инструкцию.</p>
<p>Требования: XAMPP с PHP 8.3, Composer, Node.js (LTS), MySQL.</p>

1. Установите PHP, Composer и Node.js (если еще не установлены). Раскомментируйте extension=gd в php.ini.

2. Скопируйте репозиторий и перейдите в папку:
- git clone https://github.com/Radianser/Social-media.git
- cd Social-media

3. Скопируйте .env.example в .env и настройте подключение к базе данных (обычно DB_HOST=127.0.0.1, DB_DATABASE=social_db, DB_USERNAME=root, DB_PASSWORD=).

4. Установите зависимости:
- composer install
- npm install

5. Сгенерируйте ключ и примените миграции:
- php artisan key:generate
- php artisan migrate
- php artisan storage:link
- php artisan config:clear
- php artisan optimize:clear

6. Запустите Vite и встроенный сервер Laravel:
- npm run build
- php artisan serve

7. Запустите Redis:
- npm install -g redis-cli
- npx redis-local
- rdcli ping (проверка) npx redis-cli ping

Приложение доступно по адресу: http://localhost:8000

## Какие функции есть
- Регистрация и авторизация с использованием Laravel Breeze
- Возможность добавлять/редактировать/удалять посты/комментарии
- Счетчик количества символов при вводе текста (ограничение 1000 символов)
- Ответы на посты других пользователей и просмотр всех ответов у конкретного поста
- Отметка о количестве прошедшего времени у постов/комментариев с момента их публикации
- Отметка о редактировании сообщения
- Возможность ответить на конкретный комментарий
- У картинок и видео можно открыть окно просмотра с комментариями пользователей. Реализовано с помощью Pinia (бывший Vuex)
- Функция пролистывания картинок в окне просмотра (стрелки влево/вправо)
- Определение ссылок в тексте и автоматическая ставка блока с оформленной ссылкой в конце поста
- Копирование и вставка файлов в инпут любыми способами (копирование/перетаскивание файла/текста/ссылки), причем ссылки на фото и видео вставяться как фото и видео
- Парсинг ссылок на такие ресурсы как VK, YouTube, Twitch
- Бесконечная прокрутка постов в ленте (подгрузка постов)
- Возможность загружать аватары и обложки профиля
- Функция определения пользователя в сети, либо времени его последней активности
- Поиск по пользователям
- Галерея и возможность ее просматривать у других пользователей (если у них есть фото)
- Смена языка (ru/en) и темы (светлая/темная)
- Использование Redis для кэширования данных
- Загрузка файлов осуществляется с помощью библиотеки Resumable JS
- Конвертация картинок в формат 'webp' производится с помощью библиотеки Intervention Image

В проекте отсутствуют личные сообщения. Мессенджер можно посмотреть в соседнем репозитории - <a href="https://github.com/Radianser/Chat" target="_blank">Chat</a>
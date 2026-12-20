## TECHNICAL SKILLS

<b>Frontend:</b> Vue, Tailwind CSS.<br/>
<b>Backend:</b> Laravel.<br/>
<b>Databases & Caching:</b> MySQL, Redis.<br/>
<b>Libraries:</b> Laravel Breeze, Resumable JS, Intervention Image.<br/>

## LAUNCH OPTIONS
<h2>1: Docker (Recommended for Mac/Linux)</h2>
<p>This method is suitable for most users. It automatically starts Nginx, PHP 8.3, MySQL, Redis, and builds the frontend.</p>
<p>Requirements: Docker Desktop installed.</p>

1. Clone the repository:
- git clone https://github.com/Radianser/Social-media.git
- cd Social-media

2. Create a .env file from the example:
- cp .env.example .env

3. Start the containers:
- docker-compose up -d --build

4. Install dependencies and generate the key (inside the container):
- docker-compose exec app composer install
- docker-compose exec app php artisan key:generate
- docker-compose exec app php artisan migrate
- docker-compose exec app php artisan storage:link
- docker-compose exec app php artisan optimize:clear

5. Build the frontend:
- docker-compose exec node npm install
- docker-compose exec node npm run build

The application is available at: http://localhost:8080

<p>For Windows users: Due to how Docker works on Windows (reading files from a bind mount), the project may run slowly. It is recommended to use WSL2 or switch to Option 2.</p>

<h2>2: Native installation for Windows (XAMPP)</h2>
<p>If you are working on Windows and want maximum speed without Docker, use this guide.</p>
<p>Requirements: XAMPP with PHP 8.3, Composer, Node.js (LTS), MySQL.</p>

1. Install PHP, Composer, and Node.js (if not already installed). Uncomment extension=gd in php.ini.

2. Clone the repository and go to the folder:
- git clone https://github.com/Radianser/Social-media.git
- cd Social-media

3. Copy .env.example to .env and configure the database connection (usually DB_HOST=127.0.0.1, DB_DATABASE=social_db, DB_USERNAME=root, DB_PASSWORD=).

4. Install dependencies:
- composer install
- npm install

5. Generate the key and apply migrations:
- php artisan key:generate
- php artisan migrate
- php artisan storage:link
- php artisan config:clear
- php artisan optimize:clear

6. Start Vite and the Laravel built-in server:
- npm run build
- php artisan serve

7. Start Redis:
- npx redis-local
- npx redis-cli ping (check)

The application is available at: http://localhost:8000

## FEATURES
- Registration and authorization using Laravel Breeze
- Ability to add/edit/delete posts/comments
- Character counter when entering text (limit of 1000 characters)
- Replies to other users' posts and viewing all replies under a specific post
- Timestamp showing the elapsed time since posts/comments were published
- Edited message indicator
- Ability to reply to a specific comment
- For images and videos, a viewing window with user comments can be opened. Implemented using Pinia
- Ability to scroll through images in the viewing window
- Detection of links in text and automatic insertion of a block with a formatted link at the end of the post
- Copying and pasting files into the input by any means (copying/dragging a file/text/link), with links to photos and videos being inserted as photos and videos
- Parsing of links to resources such as VK, YouTube, and Twitch
- Processing transitions via external links
- Infinite scrolling of posts in the feed
- Ability to upload avatars and profile covers
- Function for determining whether a user is online or showing the time of their last activity
- User search
- Gallery and the ability to view other users' galleries (if they have photos)
- Language switching (ru/en) and theme switching (light/dark)
- Use of Redis for data caching
- File uploads are handled using the Resumable JS library
- Conversion of images to the 'webp' format is performed using the Intervention Image library

The project does not include private messages. The messenger can be found in the neighboring repository - <a href="https://github.com/Radianser/Chat" target="_blank">Chat</a>
# Realtime Laravel Messages

Requirements:
- PHP 8.2
- Composer
- Laravel 10
- Redis

Setup:
1. cp .env.example .env and set DB and Redis credentials
2. composer install
3. npm install 
4. php artisan key:generate
5. php artisan migrate
6. Set .env:
    QUEUE_CONNECTION=redis
    BROADCAST_DRIVER=reverb

    REVERB_APP_ID=local
    REVERB_APP_KEY=localkey
    REVERB_APP_SECRET=localsecret

    REVERB_HOST=127.0.0.1
    REVERB_PORT=6005
    REVERB_SCHEME=http

    REDIS_HOST=127.0.0.1
    REDIS_PORT=6379

7. Run Redis (e.g. `redis-server`)
8. Start websockets: `php artisan reverb:start`
    INFO  Server running on ws://127.0.0.1:6005
9. Start queue worker: `php artisan queue:work`
10. Serve the app: `php artisan serve`
11. Open /realtime.html and test (send message)
    visit Browser:
    http://localhost:8000/test.html


Api/Example :
    Request : 
    POST  /api/messages
    {
        "sender_id": 1,
        "message": "Hello world"
    }
    Responses: 
    {
        "id": 10,
        "status": "queued"
    }



Git:
- Work on feature branch and commit frequently with descriptive messages.

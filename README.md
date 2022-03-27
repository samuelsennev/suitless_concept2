<h1>
    <img src="public/images/suitless_logo_orange_96x96.png">
</h1>

# Suitless - The startup for startups.

<p>To initialize the current version of Suitless's social network, follow the steps bellow:</p>

<h4>- STEP 1:</h4> 
<p>Make sure if composer is installed in your local machine.</p>

```
composer --v
```

If it's not:

<a href="https://getcomposer.org/download/">Download here!</a>

------------------------------------------------


<h4>- STEP 2:</h4> 
<p>Initialize a Laravel Jetstream project.</p>

```
composer require laravel/jetstream

php artisan jetstream:install inertia

npm install

num run dev
```
<u>*Note:</u> Without teams for now...

------------------------------------------------

<h4>- STEP 3:</h4> 
<p>Download laravel/websocket in your project.</p>

```
composer require beyondcode/laravel-websockets
```

<u>*Note:</u> Not needed to publish those files from vendor... already did it.

------------------------------------------------

<h4>- STEP 4:</h4>
<p>Install Laravel Echo.</p>

```
npm install --save-dev laravel-echo pusher.js
```

------------------------------------------------


<h4>- STEP 5:</h4> 
<p>Inside .env add the lines bellow:</p>

```
...

BROADCAST_DRIVER=pusher

PUSHER_APP_ID=myappid
PUSHER_APP_KEY=myappkey
PUSHER_APP_SECRET=myappsecret
PUSHER_APP_CLUSTER=mt1
PUSHER_SCHEME=http

MIX_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
MIX_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"

...
```

After setting your .env file according with your local system, run the command bellow:

```
php artisan migrate
```

<p>To test if everything is ok with websocket, run the command:</p>

```
php artisan websocket:serve
```

<p>If everything is ok, you'll probably see:</p>

```
Starting the WebSocket server on port 6001...
```

------------------------------------------------

<h4>- STEP 6:</h4> 
<p>Clone this repository to your local machine.</p>

```
git clone https://github.com/samuelsennev/suitless_concept2
```
------------------------------------------------
You are ready to code...
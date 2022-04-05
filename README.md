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
<p>Clone this repo</p>

```
git clone https://github.com/samuelsennev/suitless_concept2.git

Username: [your username]
Password: [your password] //or your personal access token

```

------------------------------------------------

<h4>- STEP 3:</h4> 
<p>Well, by the fact that we don't push Laravel's build-up files to git, for good practices, we will need to install them locally, for this cloned application</p>

<p>To do so, run these commands bellow:</p>

```
composer update

(wait till it completes)

npm install

(wait till it completes)

npm run dev
```

<u>*Note:</u> Not needed to publish those files from vendor... already did it.

------------------------------------------------

<h4>- STEP 4:</h4>
<p>Now, we need to create a .env file. You can do this by copying the .env.exmaple and pasting right in the root of the project</p>

<p>After that, you'll setup the intial settings to run this application in your machine, such as:</p>

```
APP_NAME=Laravel            //change it to: Suitless
APP_ENV=local
APP_KEY=                    //leave it empty for now
APP_DEBUG=true
APP_URL=http://localhost    //leave it or change to: http://127.0.0.1
```

<p>Time to setup the database</p>

```
// Insert your database settings, so you can use it
DB_CONNECTION=mysql
DB_HOST=localhost           // change this, if needed
DB_PORT=3306                // change this, if needed
DB_DATABASE=[your database]
DB_USERNAME=[the username you're using to access]
DB_PASSWORD=[the password, if any]
```

<p>Now, the broadcast section</p>

```
BROADCAST_DRIVER=log     //default value, change it to: pusher
...

PUSHER_APP_ID=myappid           //add this line
PUSHER_APP_KEY=myappkey         //add this line
PUSHER_APP_SECRET=myappsecret   //add this line
PUSHER_APP_CLUSTER=mt1          
PUSHER_SCHEME=http              //add this line

//These variables bellow were already set by deafault

MIX_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
MIX_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

------------------------------------------------
<h4>- STEP 5:</h4>
<p>After setting your .env file accordingly with your local system, run the command bellow:</p>

```
php artisan key:generate

php artisan migrate
```

<p>To test if everything is ok, run the command:</p>

Terminal 1:
```
php artisan serve
```

Terminal 2:
```
php artisan websocket:serve
```

<p>If everything is ok, you'll see:</p>
Terminal 1:

```
Starting Laravel development server: http://127.0.0.1:8000
[Wed Mar 30 10:33:45 2022] PHP 8.0.13 Development Server (http://127.0.0.1:8000) started
```

Terminal 2:

```
Starting the WebSocket server on port 6001...
```

------------------------------------------------

<h4>- STEP 6:</h4> 
<p>Start coding, because your application is ready to change the world, baby ;)</p>
<?php
// 2026-12-02 23:04:03

/* PHP
Topic: PDO Prepared Statements in PHP

Explanation:
Prepared statements are a secure way to execute SQL queries with user‑supplied data. They separate the query structure from the actual values, preventing SQL injection attacks. PDO (PHP Data Objects) provides a consistent interface for prepared statements across many database systems. You prepare the statement once, bind parameters, and then execute it as many times as needed. This approach also improves performance for repeated queries because the database can cache the execution plan.

Code example with comments:
// Create a PDO instance to connect to a MySQL database
$dsn = 'mysql:host=localhost;dbname=example_db;charset=utf8mb4';
$username = 'db_user';
$password = 'db_pass';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch rows as associative arrays
];
$pdo = new PDO($dsn, $username, $password, $options);

// Prepare an INSERT statement with named placeholders
$sql = 'INSERT INTO users (username, email, created_at) VALUES (:username, :email, NOW())';
$stmt = $pdo->prepare($sql); // The query is sent to the server but not executed yet

// Bind values to the placeholders and execute
$data = [
    ':username' => 'alice',
    ':email'    => 'alice@example.com',
];
$stmt->execute($data); // The statement is executed safely with the bound parameters

// For a SELECT query, you can fetch results after execution
$stmt = $pdo->prepare('SELECT id, username, email FROM users WHERE email = :email');
$stmt->execute([':email' => 'alice@example.com']);
$user = $stmt->fetch(); // Retrieve the matching row as an associative array
print_r($user); // Display the fetched user data.
*/

/* Laravel
Laravel Queues with Redis

Explanation  
Laravel queues allow you to defer time‑consuming tasks such as sending emails, processing images, or interacting with external APIs. By configuring the queue driver to use Redis, you get an in‑memory data store that provides fast, reliable message handling. Jobs are pushed onto a Redis list and workers pull them off, processing each job in isolation. This approach keeps the main request cycle snappy and improves overall application responsiveness. Laravel’s queue system also offers retry attempts, delays, and job chaining out of the box.

Code Example  

// app/Jobs/SendWelcomeEmail.php  
namespace App\Jobs;  

use Illuminate\Bus\Queueable;  
use Illuminate\Contracts\Queue\ShouldQueue;  
use Illuminate\Foundation\Bus\Dispatchable;  
use Illuminate\Queue\InteractsWithQueue;  
use Illuminate\Queue\SerializesModels;  
use App\Mail\WelcomeMail;  
use Mail;  

class SendWelcomeEmail implements ShouldQueue  
{  
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;  

    protected $user;  

    /**  
     * Create a new job instance.  
     *  
     * @param  \App\Models\User  $user  
     * @return void  
     */  
    public function __construct($user)  
    {  
        $this->user = $user;  
    }  

    /**  
     * Execute the job.  
     *  
     * @return void  
     */  
    public function handle()  
    {  
        // Send the welcome email using the built‑in Mail facade  
        Mail::to($this->user->email)->send(new WelcomeMail($this->user));  
    }  
}  

// Dispatch the job (e.g., in a controller after user registration)  
use App\Jobs\SendWelcomeEmail;  

public function register(Request $request)  
{  
    $user = User::create($request->all());  

    // Push the job onto the Redis queue named "default"  
    SendWelcomeEmail::dispatch($user);  

    return response()->json(['message' => 'User registered, welcome email queued.']);  
}  

// .env configuration for Redis queue driver  
QUEUE_CONNECTION=redis  

// config/queue.php – ensure the redis connection is defined  
'connections' => [  
    'redis' => [  
        'driver' => 'redis',  
        'connection' => 'default',  
        'queue' => env('REDIS_QUEUE', 'default'),  
        'retry_after' => 90,  
        'block_for' => null,  
    ],  
    // other connections...  
],  

// Start a worker to process the queue (run in terminal)  
php artisan queue:work redis --tries=3 --timeout=60  

// Optional: to run the worker as a daemon using Supervisor, create a config like:  
[program:laravel-queue]  
process_name=%(program_name)s_%(process_num)02d  
command=php /path/to/your/project/artisan queue:work redis --sleep=3 --tries=3  
autostart=true  
autorestart=true  
numprocs=3  
user=www-data  
redirect_stderr=true  
stdout_logfile=/path/to/your/project/storage/logs/laravel-queue.log  
*/

/* MySQL
MySQL Topic: Stored Procedures  

Explanation:  
Stored procedures are pre‑compiled SQL code stored in the MySQL server that can be executed repeatedly with optional input parameters. They help encapsulate business logic, reduce network traffic, and improve performance by avoiding repeated parsing of identical queries. You can declare variables, use flow‑control statements (IF, LOOP, WHILE), and handle errors inside a procedure. Permissions to execute a procedure are controlled separately from the underlying tables. They are useful for tasks such as batch updates, data validation, or complex calculations that need to run on the server side.  

Code Example:  
CREATE PROCEDURE TransferFunds(  
    IN p_sender_id INT,  
    IN p_receiver_id INT,  
    IN p_amount DECIMAL(10,2)  
)  
BEGIN  
    -- Verify that the sender has sufficient balance  
    DECLARE v_sender_balance DECIMAL(10,2);  
    SELECT balance INTO v_sender_balance  
    FROM accounts  
    WHERE account_id = p_sender_id  
    FOR UPDATE;  
  
    IF v_sender_balance < p_amount THEN  
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Insufficient funds';  
    END IF;  
  
    -- Deduct amount from sender  
    UPDATE accounts  
    SET balance = balance - p_amount  
    WHERE account_id = p_sender_id;  
  
    -- Add amount to receiver  
    UPDATE accounts  
    SET balance = balance + p_amount  
    WHERE account_id = p_receiver_id;  
  
    -- Record the transaction  
    INSERT INTO transactions(sender_id, receiver_id, amount, trans_date)  
    VALUES (p_sender_id, p_receiver_id, p_amount, NOW());  
END;  

-- To call the procedure:  
CALL TransferFunds(101, 202, 250.00);   (this line is an example of execution)
*/

/* JavaScript
Topic: Closures and Lexical Scoping in JavaScript  

Explanation:  
- A closure is a function that retains access to variables from its outer (enclosing) scope even after that outer function has finished executing.  
- JavaScript’s lexical scoping means a function’s scope is determined by where it is written in the source code, not by where it is called.  
- Closures enable data privacy, function factories, and partial application, making them a powerful tool for modular code.  
- They are created automatically whenever an inner function references a variable from an outer function.  
- Understanding closures helps avoid common pitfalls such as unintentionally sharing mutable state across iterations.  

Code example with comments:  
function makeCounter(start) {                 // outer function creates a private variable  
    let count = start;                        // this variable is captured by the inner function  

    return function increment(step = 1) {     // the inner function forms a closure over `count`  
        count += step;                        // modifies the captured variable  
        console.log(`Current count: ${count}`); // can use it even after `makeCounter` returns  
    };                                         // the returned function retains access to `count`  

}                                             // end of `makeCounter`  

const counterA = makeCounter(10); // creates a new closure with its own `count`  
counterA();        // prints: Current count: 11  
counterA(5);       // prints: Current count: 16  

const counterB = makeCounter(0);  // independent closure, separate `count` value  
counterB(2);       // prints: Current count: 2  
counterB();        // prints: Current count: 3  

// Each counter maintains its own private state because of closures.  
*/

/* AI
Topic: Prompt Engineering for Few‑Shot Learning with OpenAI’s Completion API  

Explanation:  
Few‑shot prompting lets you teach a language model a new task by providing a handful of example input‑output pairs directly in the prompt. The model then infers the pattern and applies it to new inputs without any fine‑tuning. Careful selection of examples, clear delimiters, and concise instructions improve consistency and reduce hallucination. This technique works well for classification, data extraction, and code generation tasks. By adjusting temperature and max tokens you can trade off creativity for determinism, which is crucial when the output must follow a strict format.  

Code example (Python, using the openai library):  

import os  
import openai  

# Set your OpenAI API key – keep it out of version control  
openai.api_key = os.getenv("OPENAI_API_KEY")  

# Define a few‑shot prompt for sentiment classification  
examples = [  
    {"text": "I love this product!", "label": "Positive"},  
    {"text": "The movie was boring and too long.", "label": "Negative"},  
    {"text": "It arrived on time, but the quality is mediocre.", "label": "Neutral"}  
]  

# Build the prompt with clear separators  
prompt = "Classify the sentiment of the following sentences as Positive, Negative, or Neutral.\n\n"  
for ex in examples:  
    prompt += f"Sentence: {ex['text']}\nSentiment: {ex['label']}\n---\n"  

# New input we want the model to classify  
new_sentence = "The customer service was exceptionally helpful."  
prompt += f"Sentence: {new_sentence}\nSentiment:"  

# Call the API with deterministic settings  
response = openai.Completion.create(  
    model="gpt-4o-mini",          # lightweight model suitable for prompting  
    prompt=prompt,  
    max_tokens=5,                 # we only need the label word  
    temperature=0.0,              # deterministic output  
    stop=["---"]                  # stop at the separator if the model continues  
)  

# Extract and print the predicted label  
predicted_label = response.choices[0].text.strip()  
print(f"Predicted sentiment: {predicted_label}")   # Expected output: "Positive"   (or appropriate label)
*/


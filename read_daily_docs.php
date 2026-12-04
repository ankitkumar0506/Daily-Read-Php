<?php
// 2026-12-04 02:19:51

/* PHP
Topic: Prepared Statements with PDO  

Explanation:  
Prepared statements separate SQL code from data, preventing SQL injection attacks. PDO (PHP Data Objects) provides a uniform API for interacting with many database systems. When a statement is prepared, the database parses and compiles the query once, then can be executed multiple times with different parameters efficiently. Binding values to placeholders ensures proper escaping and type handling. This approach also improves performance for repeated queries in loops or batch operations.  

Code Example:  
<?php  
// Create a PDO connection (replace DSN, username, password with real values)  
$pdo = new PDO('mysql:host=localhost;dbname=testdb;charset=utf8mb4', 'dbuser', 'dbpass');  

// Prepare an INSERT statement with named placeholders  
$stmt = $pdo->prepare('INSERT INTO users (username, email, created_at) VALUES (:username, :email, :created)');  

// Bind values to the placeholders (automatic type detection)  
$stmt->bindValue(':username', $userName, PDO::PARAM_STR);  
$stmt->bindValue(':email', $userEmail, PDO::PARAM_STR);  
$stmt->bindValue(':created', date('Y-m-d H:i:s'), PDO::PARAM_STR);  

// Execute the prepared statement  
if ($stmt->execute()) {  
    echo 'User added successfully.';  
} else {  
    echo 'Error inserting user.';  
}  
?>
*/

/* Laravel
Topic: Eloquent One-to-Many Relationship

Explanation:
- In Laravel, a one-to-many relationship links a parent model that can have multiple child records, such as a Post having many Comments.  
- The relationship is defined in the parent model using the hasMany method and in the child model using the belongsTo method.  
- Laravel automatically infers foreign key names, but you can specify custom keys if needed.  
- Eager loading the relationship with with() reduces query count and improves performance.  
- Accessing the related models is as simple as using dynamic properties or query builder methods on the relationship.  
- This pattern is fundamental for building relational data structures in Laravel applications.  

Code example (models, migration, and controller usage):

// database/migrations/2024_01_01_000000_create_posts_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration
{
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();                     // primary key
            $table->string('title');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('posts');
    }
}

// database/migrations/2024_01_01_000001_create_comments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommentsTable extends Migration
{
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();                     // primary key
            $table->foreignId('post_id')      // foreign key linking to posts
                  ->constrained()
                  ->onDelete('cascade');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('comments');
    }
}

// app/Models/Post.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // A post can have many comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}

// app/Models/Comment.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    // A comment belongs to a single post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}

// app/Http/Controllers/PostController.php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Store a new post with its comments
    public function store(Request $request)
    {
        $post = Post::create($request->only(['title', 'body']));

        // Example: creating multiple comments for the post
        $commentsData = $request->input('comments', []); // expects array of comment contents
        foreach ($commentsData as $content) {
            $post->comments()->create(['content' => $content]);
        }

        return response()->json($post->load('comments'), 201);
    }

    // Retrieve a post with its comments using eager loading
    public function show($id)
    {
        $post = Post::with('comments')->findOrFail($id);
        return response()->json($post);
    }
}
*/

/* MySQL
Topic: Recursive Common Table Expressions (CTE) for Hierarchical Data

Explanation:
A Recursive CTE allows you to query hierarchical or tree‑structured data in a single statement.  
The CTE is defined with two parts: an anchor query that returns the root rows, and a recursive query that references the CTE itself to walk down the hierarchy.  
Each iteration adds a new level until no more rows are returned, effectively performing a depth‑first traversal.  
Recursive CTEs are useful for organizational charts, category trees, bill‑of‑materials, or any parent‑child relationship.  
MySQL 8.0+ supports this feature, making it possible to replace procedural loops with set‑based logic.

Code example (employees table with columns id, name, manager_id):

CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    manager_id INT NULL,
    FOREIGN KEY (manager_id) REFERENCES employees(id)
);

INSERT INTO employees (id, name, manager_id) VALUES
(1, 'Alice', NULL),      -- top‑level manager
(2, 'Bob', 1),
(3, 'Carol', 1),
(4, 'David', 2),
(5, 'Eve', 2),
(6, 'Frank', 3);

-- Recursive CTE to list each employee with their level in the hierarchy
WITH RECURSIVE org_chart AS (
    -- Anchor query: select the top‑level managers (no manager_id)
    SELECT
        id,
        name,
        manager_id,
        1 AS level
    FROM employees
    WHERE manager_id IS NULL

    UNION ALL

    -- Recursive part: join employees to the previous level
    SELECT
        e.id,
        e.name,
        e.manager_id,
        oc.level + 1 AS level
    FROM employees e
    INNER JOIN org_chart oc ON e.manager_id = oc.id
)
SELECT
    id,
    name,
    manager_id,
    level
FROM org_chart
ORDER BY level, manager_id, id;

-- The result shows each employee, their direct manager, and the depth (level) in the hierarchy.  
*/

/* JavaScript
Topic: Closures in JavaScript

Explanation:  
A closure is a function that retains access to the variables from its lexical scope even after that outer function has finished executing. This enables private data, function factories, and maintaining state across multiple calls without exposing variables globally. Closures are created each time a function is defined, capturing the current environment. Understanding closures helps avoid common pitfalls like unintended memory retention. They are fundamental for patterns such as module design and currying.

Code example with comments:
function makeCounter() {                     // outer function creates a private count variable
    let count = 0;                           // this variable is not accessible from outside
    return function() {                     // inner function forms a closure over count
        count += 1;                          // updates the private count
        return count;                        // returns the current count value
    };
}
const counterA = makeCounter();               // each call gets its own independent closure
console.log(counterA()); // 1
console.log(counterA()); // 2
const counterB = makeCounter();               // a separate counter with its own private count
console.log(counterB()); // 1
console.log(counterA()); // 3   // counterA continues from where it left off  
*/

/* AI
Prompt Engineering – Few‑Shot Prompting for Text Classification  

Few‑shot prompting lets a language model learn a task from just a handful of labeled examples included in the prompt.  
By presenting the model with several input‑label pairs, it can infer the pattern and apply it to new inputs without further training.  
The approach works well for tasks where collecting large datasets is costly, such as niche sentiment analysis or custom intent detection.  
Key to success is clear formatting, consistent labeling, and keeping the examples short to stay within token limits.  
When combined with temperature‑0 sampling, the model’s predictions become deterministic and reliable for production use.  

# Code example (Python, OpenAI API)  

import os  
import openai  

# Load your API key from environment variable  
openai.api_key = os.getenv("OPENAI_API_KEY")  

# Define a few‑shot prompt for sentiment classification  
prompt = """Classify the sentiment of the following sentences as Positive, Negative, or Neutral.

Sentence: I love the new design of the app!  
Sentiment: Positive

Sentence: The update caused many crashes on my device.  
Sentiment: Negative

Sentence: The app works as expected.  
Sentiment: Neutral

Sentence: {input_sentence}
Sentiment:"""  

def classify_sentiment(text):  
    # Insert the user‑provided sentence into the prompt  
    filled_prompt = prompt.format(input_sentence=text)  

    response = openai.Completion.create(  
        model="text-davinci-003",  
        prompt=filled_prompt,  
        max_tokens=1,            # Only need the single word label  
        temperature=0,          # Deterministic output  
        top_p=1,  
        stop=["\n"]             # Stop at end of line  
    )  

    # The model returns the label with possible whitespace – strip it  
    sentiment = response.choices[0].text.strip()  
    return sentiment  

# Example usage  
print(classify_sentiment("The battery life is terrible after the recent update."))   # Expected: Negative  
*/


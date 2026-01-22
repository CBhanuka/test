<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Website</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 2rem 0;
            text-align: center;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        main {
            padding: 3rem 0;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        h2 {
            color: #2575fc;
            margin-bottom: 1rem;
            border-bottom: 2px solid #eee;
            padding-bottom: 0.5rem;
        }
        
        p {
            margin-bottom: 1rem;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .feature-item {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #2575fc;
        }
        
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        .button {
            display: inline-block;
            background: #2575fc;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .button:hover {
            background: #1a5fd8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .server-info {
            background: #e8f4ff;
            border-left: 4px solid #6a11cb;
            padding: 1rem;
            border-radius: 5px;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Welcome to My Simple Website</h1>
            <p class="subtitle">A clean, modern PHP web page</p>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h2>About This Page</h2>
                <p>This is a simple index.php web page with a clean, modern design. It's fully responsive and works on all devices.</p>
                <p>The page includes examples of:</p>
                <ul>
                    <li>Responsive layout with CSS Grid and Flexbox</li>
                    <li>Modern CSS styling with gradients and shadows</li>
                    <li>Clean typography and spacing</li>
                    <li>Interactive elements with hover effects</li>
                </ul>
                
                <div class="server-info">
                    <h3>PHP Server Information</h3>
                    <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                    <p><strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
                    <p><strong>Page Generated:</strong> <?php echo date('F j, Y, g:i a'); ?></p>
                </div>
                
                <a href="#" class="button" style="margin-top: 1rem;">Learn More</a>
            </div>
            
            <h2>Features</h2>
            <div class="features">
                <div class="feature-item">
                    <h3>Responsive Design</h3>
                    <p>Automatically adjusts to look great on phones, tablets, and desktops.</p>
                </div>
                
                <div class="feature-item">
                    <h3>Modern CSS</h3>
                    <p>Uses CSS Grid, Flexbox, gradients, and shadows for a contemporary look.</p>
                </div>
                
                <div class="feature-item">
                    <h3>PHP Integration</h3>
                    <p>Dynamic content generation using PHP server-side scripting.</p>
                </div>
            </div>
            
            <div class="card">
                <h2>Dynamic Content Example</h2>
                <p>Here's some dynamic content generated by PHP:</p>
                <p><strong>Current Timestamp:</strong> <?php echo time(); ?></p>
                <p><strong>Random Number:</strong> <?php echo rand(1, 100); ?></p>
                <p><strong>Your IP Address:</strong> <?php echo $_SERVER['REMOTE_ADDR']; ?></p>
                
                <button class="button" onclick="alert('Hello from JavaScript!')">Click Me</button>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Simple PHP Website. All rights reserved.</p>
            <p>Page loaded at: <?php echo date('H:i:s'); ?></p>
        </div>
    </footer>

    <script>
        // Simple JavaScript example
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded successfully!');
            
            // Add click event to all feature items
            document.querySelectorAll('.feature-item').forEach(item => {
                item.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 200);
                });
            });
        });
    </script>
</body>
</html>
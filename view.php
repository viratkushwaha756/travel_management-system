<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Packages - GoTrip</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://kit.fontawesome.com/f30fac2c61.js" crossorigin="anonymous"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 40px;
        }
        .packages {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            cursor: pointer;
            border-left: 5px solid #3498db;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 2px solid #ecf0f1;
        }
        .card h3 {
            margin: 10px;
            font-size: 1.6em;
            color: #34495e;
        }
        .card p {
            margin: 0 10px 10px 10px;
            color: #7f8c8d;
            text-align: justify;
        }
        .card p strong {
            color: #2980b9;
        }
        .card-buttons {
            display: flex;
            justify-content: space-between;
            padding: 15px 10px;
            background-color: #ecf0f1;
            border-top: 2px solid #ecf0f1;
        }
        .btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background: #2980b9;
        }
        .book {
            background: #2ecc71;
        }
        .book:hover {
            background: #27ae60;
        }
        .packages-section {
            max-width: 1200px;
            margin: 0 auto;
        }
       
        footer {
            margin-top: 40px;
            text-align: center;
            color:white;
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav>
        <div class="logo"><h1>Go<span>Trip</span></h1></div>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="packages.html">Packages</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="login.html">Login</a></li>
            <li><a href="signup.html">Signup</a></li>
            <li><a href="dashboard.html">Dashboard</a></li>
        </ul>
    </nav>

    <!-- Heading -->
    <h1>🌍 Explore Our Travel Packages</h1>

    <!-- Packages Section -->
    <div class="packages-section">
        <div class="packages">
            <?php
            $packages = [
                [
                    "image" => "assets/p1.webp",
                    "title" => "Romantic Paris Getaway",
                    "price" => "$1,200",
                    "destination" => "paris",
                    "description" => "Enjoy the city of love with a romantic Seine river cruise, Eiffel Tower tour, and luxury stay.",
                    "facilities" => "5-star Hotel, Breakfast, Airport Transfer, Eiffel Tower Access",
                    "services" => "Guide, Local Transport, Free WiFi"
                ],
                [
                    "image" => "assets/p2.webp",
                    "title" => "Maldives Beach Escape",
                    "price" => "$2,500",
                    "destination" => "maldives",
                    "description" => "Relax in overwater bungalows with turquoise sea views and all-inclusive beach resort access.",
                    "facilities" => "Luxury Resort, Water Sports, Spa, Breakfast & Dinner",
                    "services" => "Snorkeling Gear, Room Service, Private Beach"
                ],
                [
                    "image" => "assets/p3.webp",
                    "title" => "Japan Culture Tour",
                    "price" => "$2,100",
                    "destination" => "japan",
                    "description" => "Explore temples, bullet trains, cherry blossoms and sushi-making workshops across Japan.",
                    "facilities" => "Hotels, Rail Pass, City Passes",
                    "services" => "Tour Guide, Cultural Classes, Translator Support"
                ],
                [
                    "image" => "assets/p4.webp",
                    "title" => "Egyptian Wonders",
                    "price" => "$1,450",
                    "destination" => "egypt",
                    "description" => "Step back in time and witness the pyramids, Nile cruise, and ancient Egyptian civilization.",
                    "facilities" => "Cruise Cabin, Camel Ride, Hotel Stay",
                    "services" => "Guide, Entrance Tickets, Airport Transfer"
                ],
                [
                    "image" => "assets/p5.webp",
                    "title" => "Thailand Tropical Tour",
                    "price" => "$950",
                    "destination" => "thailand",
                    "description" => "Visit Bangkok, Phuket, and Krabi with cultural sites, island hopping and beach relaxation.",
                    "facilities" => "Hotel, Island Tours, Thai Food Experience",
                    "services" => "Boat Ride, Beach Party Pass, Thai Massage"
                ],
                [
                    "image" => "assets/p6.webp",
                    "title" => "Italian Adventure",
                    "price" => "$1,800",
                    "destination" => "italy",
                    "description" => "Discover Rome, Venice, and Florence with wine tasting, art tours, and delicious cuisine.",
                    "facilities" => "3 Cities Hotels, Gondola Ride, Vatican Visit",
                    "services" => "Breakfast, Tour Guide, Museum Entry"
                ]
            ];

            foreach ($packages as $package) {
                echo '
                <div class="card">
                    <img src="'.$package["image"].'" alt="">
                    <h3>'.$package["title"].'</h3>
                    <p><strong>Price:</strong> '.$package["price"].'</p>
                    <p><strong>Description:</strong> '.$package["description"].'</p>
                    <p><strong>Facilities:</strong> '.$package["facilities"].'</p>
                    <p><strong>Services:</strong> '.$package["services"].'</p>
                    <div class="card-buttons">
                        <a href="book.php?package='.$package["destination"].'"><button class="btn book">Book Now</button></a>
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 GoTrip. All Rights Reserved.</p>
    </footer>
</body>
</html>

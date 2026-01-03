<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details Page</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f0f0f0;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            padding: 20px;
        }

        .card {
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 250px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }
        .card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        .card-content {
            padding: 15px;
            text-align: center;
        }
        .card-content h3 {
            margin-bottom: 10px;
            font-size: 18px;
            color: #333;
        }
        .card-content p {
            margin-bottom: 10px;
            font-size: 16px;
            color: #666;
        }

        .card-content button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .card-content .buy-now {
            background-color: #007bff;
            color: white;
            margin-bottom: 10px;
        }
        .card-content .buy-now:hover {
            background-color: #0056b3;
        }

        .card-content .add-to-cart {
            background-color: #28a745;
            color: white;
        }
        .card-content .add-to-cart:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <img src="https://plus.unsplash.com/premium_photo-1681426673022-db3d911ea11a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8ZW5naW5lfGVufDB8fDB8fHww" alt="Product Image">
            <div class="card-content">
                <h3>Toyota Grande pistoms</h3>
                <p>10,000</p>
                <button class="buy-now">Buy Now</button>
                <button onclick="prompt('Are you sure, You wanna Buy this one?')" class="add-to-cart">Add to Cart</button>
            </div>
        </div>
        <div class="card">
            <img src="https://plus.unsplash.com/premium_photo-1682141708282-3a4f7023e1bb?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8ZW5naW5lfGVufDB8fDB8fHww" alt="Product Image">
            <div class="card-content">
                <h3>Mehran pistoms</h3>
                <p>7,000</p>
                <button class="buy-now">Buy Now</button>
                <button onclick="prompt('Are you sure, You wanna Buy this one?')" class="add-to-cart">Add to Cart</button>
            </div>
        </div>
        <div class="card">
            <img src="https://images.unsplash.com/photo-1576666735112-87a8ea71671c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fGVuZ2luZXxlbnwwfHwwfHx8MA%3D%3D" alt="Product Image">
            <div class="card-content">
                <h3>Honda Civic 9th pistoms</h3>
                <p>17,000</p>
                <button class="buy-now">Buy Now</button>
                <button onclick="prompt('Are you sure, You wanna Buy this one?')" class="add-to-cart">Add to Cart</button>
            </div>
        </div>
        <div class="card">
            <img src="https://plus.unsplash.com/premium_photo-1677009541474-1fc2642943c1?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8bW90b3J8ZW58MHx8MHx8fDA%3D" alt="Product Image">
            <div class="card-content">
                <h3>Honda Civic X pistoms</h3>
                <p>15,000</p>
                <button class="buy-now">Buy Now</button>
                <button onclick="prompt('Are you sure, You wanna Buy this one?')" class="add-to-cart">Add to Cart</button>
            </div>
        </div>
        <div class="card">
            <img src="https://plus.unsplash.com/premium_photo-1681426673022-db3d911ea11a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8bW90b3J8ZW58MHx8MHx8fDA%3D" alt="Product Image">
            <div class="card-content">
                <h3>Toyota Gli pistoms</h3>
                <p>19,000</p>
                <button class="buy-now">Buy Now</button>
                <button onclick="prompt('Are you sure, You wanna Buy this one?')" class="add-to-cart">Add to Cart</button>
            </div>
        </div>
        <div class="card">
            <img src="https://plus.unsplash.com/premium_photo-1694016219798-9e08a6e9509c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTd8fGVuZ2luZXxlbnwwfHwwfHx8MA%3D%3D" alt="Product Image">
            <div class="card-content">
                <h3>Altis 1.6 pistoms</h3>
                <p>17,000</p>
                <button class="buy-now">Buy Now</button>
                <button onclick="prompt('Are you sure, You wanna Buy this one?')" class="add-to-cart">Add to Cart</button>
            </div>
        </div>
        <div class="card">
            <img src="https://images.unsplash.com/photo-1527383418406-f85a3b146499?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGVuZ2luZXxlbnwwfHwwfHx8MA%3D%3D" alt="Product Image">
            <div class="card-content">
                <h3>Toyota vitz pistoms </h3>
                <p>12,000</p>
                <button class="buy-now">Buy Now</button>
                <button onclick="prompt('Are you sure, You wanna Buy this one?')" class="add-to-cart">Add to Cart</button>
            </div>
        </div>
        <div class="card">
            <img src="https://images.unsplash.com/photo-1525841508523-2aebc593a6b7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTh8fGVuZ2luZXxlbnwwfHwwfHx8MA%3D%3D" alt="Product Image">
            <div class="card-content">
                <h3>Suzuki Caltus pistoms</h3>
                <p>9,000</p>
                <button class="buy-now">Buy Now</button>
                <button onclick="prompt('Are you sure, You wanna Buy this one?')" class="add-to-cart">Add to Cart</button>
            </div>
        </div>
    </div>
</body>
</html>

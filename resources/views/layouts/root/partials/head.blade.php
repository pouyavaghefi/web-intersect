<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="TechServices - Premium digital services marketplace">
<link rel="icon" type="image/png" href="https://pouyait.com/img/pouyait.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary: #2c3e50;
        --secondary: #3498db;
        --accent: #e74c3c;
        --light: #ecf0f1;
        --dark: #2c3e50;
    }
    body {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;background-color: #f8f9fa;}
    .navbar {box-shadow: 0 2px 10px rgba(0,0,0,0.1);}
    .nav-search-form {min-width: 300px;}
    .hero-slider {height: 500px;overflow: hidden;position: relative;}
    .hero-slide {height: 500px;background-size: cover;background-position: center;}
    .slide-content {position: absolute;bottom: 20%;left: 10%;color: white;text-shadow: 1px 1px 3px rgba(0,0,0,0.7);max-width: 600px;}
    .product-card {border-radius: 8px;overflow: hidden;transition: transform 0.3s ease, box-shadow 0.3s ease;height: 100%;background: white;margin-bottom: 20px;}
    .product-card:hover {transform: translateY(-5px);box-shadow: 0 10px 20px rgba(0,0,0,0.1);}
    .product-image {height: 200px;object-fit: cover;width: 100%;}
    .product-price {color: var(--accent);font-weight: bold;font-size: 1.2rem;}
    .add-to-cart {background-color: var(--secondary);transition: background-color 0.3s ease;color: white;border: none;}
    .add-to-cart:hover {background-color: #2980b9;color: white;}
    .section {padding: 3rem 0;}
    .section-title {position: relative;margin-bottom: 2rem;padding-bottom: 0.5rem;text-align: center;}
    .section-title:after {content: '';position: absolute;bottom: 0;left: 50%;transform: translateX(-50%);width: 80px;height: 3px;background: var(--secondary);}
    .footer {background-color: var(--dark);color: white;padding: 3rem 0 1rem;}
    .category-card {transition: transform 0.3s;height: 100%;}
    .category-card:hover {transform: translateY(-5px);}
    @media screen and (max-width: 767px) {
        .slide-content h2 {font-size: 1.5rem;}
        .slide-content p {display: none;}
        .nav-search-form {min-width: 100%;margin: 10px 0;}
    }
</style>

<!DOCTYPE html>
<html>
<head>
    <title>TechNews - Search</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f8;
        }
        .navbar {
            background-color: #1e293b;
        }
        .news-img {
            height: 180px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="/">TechNews</a>
    </div>
</nav>

<div class="container mt-4">

    <h2>Search Results</h2>

    <form action="#" method="get" class="d-flex mb-4">
        <input type="text" class="form-control me-2" placeholder="Search technology news...">
        <button class="btn btn-primary">Search</button>
    </form>

    <p class="text-muted">Results for: Artificial Intelligence</p>

    <div class="card mb-3 shadow-sm">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995"
                     class="img-fluid news-img w-100">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5>Artificial Intelligence is Changing the World</h5>
                    <p>Explore how AI is changing industries, education and daily life.</p>
                    <a href="/article" class="btn btn-primary">Read More</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3 shadow-sm">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475"
                     class="img-fluid news-img w-100">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5>Latest Technology Innovations</h5>
                    <p>Discover new technology trends and digital innovations.</p>
                    <a href="/article" class="btn btn-primary">Read More</a>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
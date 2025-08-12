<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .carousel {
 position: relative;
 width:100%;
 height: 460px;
 overflow: hidden;
 margin-top: -40px;
 box-shadow: rgba(72, 135, 202, 0.8) 0 0 90px 33px;
}

.slide {
 position: absolute;
 width: 100%;
 height: 500px;
 opacity: 0;
 transition: opacity 1s ease-in-out;
 
}

.slide:first-child {
 opacity: 1;
}
    </style>
</head>
<body>
    <div class="carousel">
        <div class="slide"><img src="../asset/download (1).png" alt="" height="100%" width="100%" ></div>
        <div class="slide"><img src="../asset/download.png" alt="" height="100%" width="100%x" ></div>
        <div class="slide"><img src="../asset/download (2).png" alt="" height="100%" width="100%"></div>
       </div>
    <script>
        var carousel = document.querySelector('.carousel');
var slides = document.querySelectorAll('.slide');
var currentIndex = 0;
var slideInterval = 3000; 

function nextSlide() {
 slides[currentIndex].style.opacity = 0;
 currentIndex = (currentIndex + 1) % slides.length;
 slides[currentIndex].style.opacity = 1;
}

function previousSlide() {
 slides[currentIndex].style.opacity = 0;
 currentIndex = (currentIndex - 1 + slides.length) % slides.length;
 slides[currentIndex].style.opacity = 1;
}

// Start slideshow
var slideIntervalID = setInterval(nextSlide, slideInterval);
    </script>
</body>
</html>
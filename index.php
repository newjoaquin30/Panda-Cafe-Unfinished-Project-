<?php
    require_once "components/model/connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="css/style.css">
    <title>Panda Cafe</title>
</head>
<body>
    <main class="landing-container">
        <header class="landing-contents">
            <div class="box">
                <h2 class="header-title" data-aos="fade-up" data-aos-duration="1300">Great Times.</h2>
                <h2 class="header-title" data-aos="fade-up" data-aos-duration="1350">Coffee Break.</h2>
                <h2 class="header-title sub-header" data-aos="fade-up" data-aos-duration="1400">Better Moments.</h2>
                <div class="line" data-aos="fade-up" data-aos-duration="1450"></div>

                <p class="text" data-aos="fade-up" data-aos-duration="1500">Step into a cozy place where every cups is brewed with
                    passion, dedication, and a vibe to coze up shared with moments.
                </p>

                <ul class="header-buttons" data-aos="fade-up" data-aos-duration="1550">
                    <li class="button"><button class="explore"><ion-icon name="clipboard-outline"></ion-icon>Explore our menu</button></li>
                    <li class="button"><button class="explore reservation"><ion-icon name="calendar-outline"></ion-icon>Book a Reservation</button></li>
                </ul>
            </div>
        </header>
        <div class="image">
            <img src="./img/background-img/background.png" alt="">
        </div>
    </main>    

    <nav class="landing-nav">
        <div class="nav-logo">
            <h1 class="logo-name"><span class="logo">&#128060;</span> <span class="name">Panda Cafe</span></h1>
        </div>

        <ul class="nav-links">
            <li class="link"><a href="">Menu</a></li>
            <li class="link"><a href="">Products</a></li>
            <li class="link"><a href="">Contact</a></li>
            <li class="link"><a href="">Gallery</a></li>
            <li class="link"><a href="">Visit us</a></li>
            <li class="link"><a href="">Reservation</a></li>
        </ul>

        <ul class="buttons">
            <li><button class="signin" id="signing">Sign In</button></li>
            <li><button class="signup" id="signup">Sign Up</button></li>
        </ul>
    </nav>    

    <section class="about-container">
        <div class="about-contents">
            <div class="image">
                <img src="img/image.png" alt="">
            </div>

            <div class="text">
                <h2 class="about-title">About us</h2>
                <p class="text-1">Lorem, ipsum dolor sit amet 
                    consectetur adipisicing elit. Atque distinctio 
                    error harum ut cupiditate nesciunt eum maiores 
                    fugit rerum ipsa molestiae, repellendus accusantium 
                    deserunt obcaecati quas sed consequuntur tempora delectus?</p>
            </div>
        </div>

        <div class="product-contents">
            <div class="texts">
                <h2 class="product-title">Our Menu</h2>
                <p class="text-2">Lorem ipsum dolor sit amet, 
                    consectetur adipisicing elit. Repellat, 
                    dolor voluptatum consectetur aperiam unde 
                    blanditiis dolores recusandae quod quis, 
                    ab animi accusantium maxime nemo cum ex! Atque error eaque saepe.</p>
            </div>

            <div class="products">
                <div class="product">
                    <div class="card">
                        <div class="ion">
                            <ion-icon name="cafe-outline"></ion-icon>
                        </div>

                        <h3 class="name">Cappucino</h3>
                        <p class="price">Php 305.9</p>
                    </div>
                    <div class="card">
                        <div class="ion">
                            <ion-icon name="cafe-outline"></ion-icon>
                        </div>

                        <h3 class="name">Java Chip</h3>
                        <p class="price">Php 200 (size vary)</p>
                    </div>
                    <div class="card">
                        <div class="ion">
                            <ion-icon name="cafe-outline"></ion-icon>
                        </div>

                        <h3 class="name">Iced Coffee</h3>
                        <p class="price">Php 500</p>
                    </div>
                    <div class="card">
                        <div class="ion">
                            <ion-icon name="cafe-outline"></ion-icon>
                        </div>

                        <h3 class="name">Green Tea</h3>
                        <p class="price">Php 350</p>
                    </div>
                    <div class="card">
                        <div class="ion">
                            <ion-icon name="cafe-outline"></ion-icon>
                        </div>

                        <h3 class="name">Matcha Coffee</h3>
                        <p class="price">Php 235</p>
                    </div>
                    <div class="card">
                        <div class="ion">
                            <ion-icon name="cafe-outline"></ion-icon>
                        </div>

                        <h3 class="name">Matcha w/ Float</h3>
                        <p class="price">Php 290</p>
                    </div>  
                </div>
            </div>
        </div>

        <div class="gallery-contents">
            <div class="galleries">
                <div class="gallery">
                    <div class="card">
                        <div class="image">
                            <img src="./img/gallery/gallery-1.jpg" alt="">
                        </div>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="./img/gallery/gallery-2.avif" alt="">
                        </div>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="./img/gallery/gallery-3.jfif" alt="">
                        </div>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="./img/gallery/gallery-4.jpg" alt="">
                        </div>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="./img/gallery/gallery-5.jfif" alt="">
                        </div>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="./img/gallery/gallery-6.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>

            <div class="headers">
                <h2 class="gallery-title">Our Gallery</h2>
                <p class="text-3">Lorem ipsum dolor sit, amet 
                    consectetur adipisicing elit. Distinctio, 
                    magni. Hic, vitae! Similique totam voluptatum, 
                    atque mollitia cum voluptate enim exercitationem 
                    corrupti distinctio labore aperiam ut ipsa odio doloremque magnam?</p>
            </div>
        </div>
    </section>

    <footer class="footer-container">
        <div class="contact-section">
            <h2 class="contact-title">Want to have premium brew?</h2>
            <h3 class="contact-text">Send your email here and experience the delicacy of premium taste!</h3>
            <div class="contact-submission">
                <input type="email" name="" id="">
                <button class="send">Send <ion-icon name="paper-plane-outline"></ion-icon></button>
            </div>
        </div>

        <div class="social">
            <h3 class="social-title">Follow us on social media!</h3>
            <div class="links">
                <a href=""><ion-icon name="logo-facebook"></ion-icon> Facebook</a>
                <a href=""><ion-icon name="logo-instagram"></ion-icon> Instagram</a>
                <a href=""><ion-icon name="logo-twitter"></ion-icon> Twitter</a>
                <a href=""><ion-icon name="logo-whatsapp"></ion-icon> WhatsApp</a>
            </div>
        </div>


        <div class="card-links">
            <div class="other-links">
                <div class="card">
                    <h3 class="useful">Useful Links</h3>
                    <a href="">Dashboard</a>
                    <a href="">Settings</a>
                    <a href="">Products</a>
                    <a href="">Menu</a>
                </div>
                <div class="card">
                    <h3 class="useful">Resources</h3>
                    <a href="">Third-Party</a>
                    <a href="https://dribbble.com/shots/27497573-Bean-Bloom-Coffee-Shop-Website-UI-UX-Design">Dribbble (Ref)</a>
                    <a href="">Cookies</a>
                    <a href="">Policies</a>
                </div>
                <div class="card">
                    <h3 class="useful">Branches</h3>
                    <a href="">PDC Makati</a>
                    <a href="">PDC Las Pinas</a>
                    <a href="">PDC Taguig</a>
                    <a href="">PDC Quezon</a>
                </div>
                <div class="card">
                    <h3 class="useful">Details</h3>
                    <a href="">(02) 999-222-039</a>
                    <a href="">(02) 999-222-040</a>
                    <a href="">pandacafe@yahoo.com.ph</a>
                    <a href="">pandacafe@gmail.com</a>
                </div>
            </div>
        </div>

        <div class="copyright">
            <h3 id="copyright"></h3>
            <div class="terms">
                <a href="">Terms & Conditions</a>
                <a href="">Data Protection</a>
                <a href="">Privacy Policy</a>
            </div>
        </div>
    </footer>


    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
      <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
  <script src="ts/copyright.ts"></script>
  <script src="ts/login-page.ts"></script>
  <script src="ts/signup.ts"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

</head>
<body>

<!-- navbar  -->

<nav class="navbar navbar-expand-lg navbar-dark custom-nav">
  <div class="container">

    <a class="navbar-brand logo" href="#">logo</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="menu">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Landing</a></li>
        <li class="nav-item"><a class="nav-link" href="#">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
      </ul>
    </div>

  </div>
</nav>


<!-- hero section  -->

<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">

      <!-- left side -->

      <div class="col-lg-6">
        <p class="studio">PHOTOGRAPHY STUDIO</p>

        <h1 class="hero-title">
          PICTURE <br>
          PERFECT
        </h1>

        <p class="hero-text">
          Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet.
        </p>
      </div>

      <!-- right side -->

      <div class="col-lg-6 text-center">
        <img src="https://assets.nicepagecdn.com/11a8ddce/6348401/images/2148548991.jpg"
             class="img-fluid hero-img">
      </div>

    </div>
  </div>
</section>



<!-- gallery section  -->

<section class="gallery-section">
  <div class="container">
    <div class="row">
      
      <div class="col-lg-4 mb-4">
        <img src="https://assets.nicepagecdn.com/11a8ddce/6348401/images/2149253143.jpg" class="left-img">
        
        <div class="bottom-text-area mt-4">
          <h3>Capturing Timeless Moments</h3>
          <p>
            Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua.
          </p>
        </div>
      </div>

      <div class="col-lg-8">
        <p class="top-text text-center">
          Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua.
        </p>
        
        <div class="main-image-wrapper">
          <img src="https://assets.nicepagecdn.com/11a8ddce/6348401/images/pexels-nazila-21345908.jpg" class="main-img">
        </div>
      </div>

    </div>
  </div>
</section>
<br><br><br><br>


<!-- features section  -->

<section class="features-section">

  <div class="container">

    <div class="row g-4">

      <div class="col-md-6">
        <div class="feature-box text-center">
          <i class=" icon fa-solid fa-mobile-screen-button"></i>
          <h5>ARTFUL IMAGE CREATION</h5>
          <p>Sample text. Click to select the Text Element.</p>
        </div>
      </div>

      <div class="col-md-6">
        <div class="feature-box text-center">
          <i class=" icon fa-regular fa-lightbulb"></i>
          <h5>LIFE BEHIND THE LENS</h5>
          <p>Sample text. Click to select the Text Element.</p>
        </div>
      </div>

      <div class="col-md-6">
        <div class="feature-box text-center">
         <i class=" icon fa-regular fa-lightbulb"></i>
          <h5>FREEZE FRAME MOMENTS</h5>
          <p>Sample text. Click to select the Text Element.</p>
        </div>
      </div>

      <div class="col-md-6">
        <div class="feature-box text-center">
          <i class=" icon fa-solid fa-list-check"></i>
          <h5>PHOTOGRAPHY REDEFINED</h5>
          <p>Sample text. Click to select the Text Element.</p>
        </div>
      </div>

    </div>

  </div>

</section>
<br><br><br>
<!-- middle image  -->

<div class="middle">
    <img src="{{ asset('images/test1.jpg') }}" alt="">
</div>

<br><br><br>


<!-- team section  -->



<section class="team-section">
  <div class="container text-center">

    <div class="row">

      <!-- person 1 -->
      <div class="col-md-4 team-member">
        <div class="team-img">
          <img src="{{ asset('images/picture1.jpg') }}" alt="">
        </div>
        <h5>LINDA ALVAREZ</h5>
        <p>Sales Manager</p>
      </div>

      <!-- person 2 -->
      <div class="col-md-4 team-member">
        <div class="team-img">
          <img src="{{ asset('images/picture2.jpg') }}" alt="">
        </div>
        <h5>NAT REYNOLDS</h5>
        <p>Accountant-auditor</p>
      </div>

      <!-- person 3 -->
      <div class="col-md-4 team-member">
        <div class="team-img">
          <img src="{{ asset('images/picture3.jpg') }}" alt="">
        </div>
        <h5>BETTY NILSON</h5>
        <p>Chief Accountant</p>
      </div>

    </div>
  </div>
</section>

<!-- about section  -->


<div class="container">

<h2>VISION</h2>
<br>
<P>A photographer captures life’s most memorable moments through the lens, turning everyday scenes into<BR> lasting art. Skilled in lighting, composition, and timing, they tell stories and evoke emotions with each shot.</P>
<br>
<h2>MISSION</h2>
<p>A photographer captures life’s most memorable moments through the lens, turning everyday scenes into<BR> lasting art. Skilled in lighting, composition, and timing, they tell stories and evoke emotions with each shot.</p>

 </div>

 <br><br><br><br><br><br><br>

<!-- visual section  -->



<section class="gallery-grid">
  <div class="container">

    <h4 class="mb-5">VISUAL STORYTELLING EXPERT</h4>

    <div class="row g-3">

      <!-- image 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="photo-item">
          <img src="{{ asset('images/1.jpg') }}" class="photo-img" alt="">
        </div>
      </div>

      <!-- image 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="photo-item">
          <img src="{{ asset('images/2.jpg') }}" class="photo-img" alt="">
        </div>
      </div>

      <!-- image 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="photo-item">
          <img src="{{ asset('images/3.jpg') }}" class="photo-img" alt="">
        </div>
      </div>

      <!-- image 4 -->
      <div class="col-lg-4 col-md-6">
        <div class="photo-item">
          <img src="{{ asset('images/4.jpg') }}" class="photo-img" alt="">
        </div>
      </div>

      <!-- image 5 -->
      <div class="col-lg-4 col-md-6">
        <div class="photo-item">
          <img src="{{ asset('images/5.jpg') }}" class="photo-img" alt="">
        </div>
      </div>

      <!-- image 6 -->
      <div class="col-lg-4 col-md-6">
        <div class="photo-item">
          <img src="{{ asset('images/6.jpg') }}" class="photo-img" alt="">
        </div>
      </div>

    </div>

  </div>
</section>


<br><br><br><br><br><br><br><br><br>

<!-- moment secton  -->


<section class="capturing-section">
  <div class="container">

    <div class="capturing-grid">

      <!-- left side -->
      <div class="left-side">

        <p class="top-text">
          Sample text. Click to select the Text Element.
        </p>

        <img src="{{ asset('images/moment2.jpg') }}" class="left-image" alt="">

      </div>


      <!-- right side -->
      <div class="right-side">

        <img src="{{ asset('images/moment1.jpg') }}" class="right-image" alt="">

        <div class="right-text">
          <h3>CAPTURING TIMELESS MOMENTS</h3>
          <p>Sample text. Click to select the Text Element.</p>
        </div>

      </div>

    </div>

  </div>
</section>


<!-- testimonial section  -->


<section class="testimonial-section">
  <div class="container">
    <div class="row justify-content-center">

      <!-- card 1 -->

      <div class="col-md-5 testimonial-card">
        <p class="testimonial-text">
          "Aenean pulvinar dui ornare, feugiat lorem non, ultrices justo.
          Mauris efficitur, mauris in auctor euismod, quam elit ultrices urna,
          eget eleifend arcu risus id metus. Maecenas ex enim, mattis eu velit vitae."
        </p>

        <div class="testimonial-img">
          <img src="{{ asset('images/formal1.jpg') }}" alt="">
        </div>

        <h4>MATTIE SMITH</h4>
        <span>CHIEF ACCOUNTANT</span>
      </div>

      <!-- card 2 -->
       
      <div class="col-md-5 testimonial-card">
        <p class="testimonial-text">
          "Aenean pulvinar dui ornare, feugiat lorem non, ultrices justo.
          Mauris efficitur, mauris in auctor euismod, quam elit ultrices urna,
          eget eleifend arcu risus id metus. Maecenas ex enim, mattis eu velit vitae."
        </p>

        <div class="testimonial-img">
          <img src="{{ asset('images/formal2.jpg') }}" alt="">
        </div>

        <h4>NAT REYNOLDS</h4>
        <span>ACCOUNTANT-AUDITOR</span>
      </div>

    </div>
  </div>
</section>

<!-- down picture  -->

<div class="middle">
    <img src="{{ asset('images/down-pic.jpg') }}" alt="">
</div>

<br><br><br><br>



<!-- Q&A section -->

<div class="custom-section container">
  
  <details>
    <summary>WHAT'S YOUR PRICING?</summary>
    <div class="content">
       Answer. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur id suscipit ex. Suspendisse rhoncus laoreet purus quis elementum. Phasellus sed efficitur dolor, et ultricies sapien. Quisque fringilla sit amet dolor commodo efficitur. Aliquam et sem odio. In ullamcorper nisi nunc, et molestie ipsum iaculis sit amet.
    </div>
  </details>

  <details>
    <summary>DO YOU TRAVEL?</summary>
    <div class="content">
      Answer. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur id suscipit ex. Suspendisse rhoncus laoreet purus quis elementum. Phasellus sed efficitur dolor, et ultricies sapien. Quisque fringilla sit amet dolor commodo efficitur. Aliquam et sem odio. In ullamcorper nisi nunc, et molestie ipsum iaculis sit amet.
    </div>
  </details>

  <details>
    <summary>HOW TO BOOK?</summary>
    <div class="content">
       Answer. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur id suscipit ex. Suspendisse rhoncus laoreet purus quis elementum. Phasellus sed efficitur dolor, et ultricies sapien. Quisque fringilla sit amet dolor commodo efficitur. Aliquam et sem odio. In ullamcorper nisi nunc, et molestie ipsum iaculis sit amet.
    </div>
  </details>


  <details>
    <summary>What’s included packages? </summary>
    <div class="content">
      Answer. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur id suscipit ex. Suspendisse rhoncus laoreet purus quis elementum. Phasellus sed efficitur dolor, et ultricies sapien. Quisque fringilla sit amet dolor commodo efficitur. Aliquam et sem odio. In ullamcorper nisi nunc, et molestie ipsum iaculis sit amet.
    </div>
  </details>

</div>

<!-- footer section  -->
 
<section class="contact-section">
    <div class="container">
        <div class="row ">
            <div class="col-md-8">
                
                <h2 class="form-title">GET IN TOUCH</h2>

                <form>
                    <div class="mb-4">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control custom-input" id="name" placeholder="Enter your Name">
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control custom-input" id="email" placeholder="Enter a valid email address">
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control custom-input" id="message" rows="4" placeholder="Enter your message"></textarea>
                    </div>

                    <button type="submit" class="btn btn-outline-light submit-btn">SUBMIT</button>
                </form>

            </div>
        </div>
    </div>
</section>































































    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
@extends('layouts.main.app')

@section('content')
    {{-- Section 1 --}}
    <section class="mt-5 bg-primary">
        <div id="template-mo-zay-hero-carousel" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#template-mo-zay-hero-carousel" data-slide-to="0" class="active" aria-current="true"></li>
                <li data-target="#template-mo-zay-hero-carousel" data-slide-to="1">
                </li>
                <li data-target="#template-mo-zay-hero-carousel" data-slide-to="2" class=""></li>
            </ol>
            <div class="carousel-inner p-5">
                <div class="carousel-item active carousel-item-start" id="carousel-item-1">
                    <div class="container">
                        <div class="row p-5">
                            <div class="mx-auto col-md-8 col-lg-6 order-lg-first d-none d-md-block">
                                <img class="img-fluid" src="{{ asset('img/main/section-1/1.svg') }}" alt="painting">
                            </div>
                            <div class="col-lg-6 mb-0 d-flex align-items-center">
                                <div class="text-align-left align-self-center">
                                    <h1 class="display-3 text-capitalize text-white">
                                        WimsNift: Nurturing Roots, Mapping the Future of Indigenous Fruit Trees.
                                    </h1>
                                    <p class='text-white'>
                                        Cultivate, Conserve, Connect – Your Digital Orchard Guardian.
                                    </p>
                                    <a class="btn btn-success" href="/">Explore</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item carousel-item-next carousel-item-start" id="carousel-item-2">
                    <div class="container">
                        <div class="row p-5">
                            <div class="mx-auto col-md-8 col-lg-6 order-lg-last d-none d-md-block">
                                <img class="img-fluid" src="{{ asset('img/main/section-1/1.svg') }}" alt="print">
                            </div>
                            <div class="col-lg-6 mb-0 d-flex align-items-center">
                                <div class="text-align-left align-self-center">
                                    <h1 class="display-3 text-capitalize text-white">WimsNift: Where Seeds Meet Screens,
                                        Mapping the Essence of Forestry Genebanks.
                                    </h1>
                                    <p class='text-white'>
                                        Blossoming Heritage, Digital Harvest – Cultivating Tomorrow's Green Legacy.
                                    </p>
                                    <a class="btn btn-success" href="/">Explore</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" id="carousel-item-3">
                    <div class="container">
                        <div class="row p-5">
                            <div class="mx-auto col-md-8 col-lg-6 order-lg-first d-none d-md-block">
                                <img class="img-fluid" src="{{ asset('img/main/section-1/1.svg') }}" alt="sculpture">
                            </div>

                            <div class="col-lg-6 mb-0 d-flex align-items-center">
                                <div class="text-align-left align-self-center">
                                    <h1 class="display-3 text-capitalize text-white">
                                        WimsNift: Nurturing Roots, Mapping the Future of Indigenous Fruit Trees.
                                    </h1>
                                    <p class='text-white'>
                                        Cultivate, Conserve, Connect – Your Digital Orchard Guardian.
                                    </p>
                                    <a class="btn btn-success" href="/">Explore</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev text-decoration-none w-auto ps-3" href="#template-mo-zay-hero-carousel"
                role="button" data-slide="prev">
                <i class="fas fa-chevron-left"></i>
            </a>
            <a class="carousel-control-next text-decoration-none w-auto pe-3" href="#template-mo-zay-hero-carousel"
                role="button" data-slide="next">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </section>
    {{-- End Section 1 --}}

    {{-- Section 2 --}}
    <section class="bg-white py-2 py-md-5">
        <div class="container">
            <div class="row text-center pt-3"  id="mission">
                <div class="col-md-6">
                    <h1 class="d-md-block text-primary font-weight-normal">
                        Our Mission <i class="fas fa-seedling ml-1"></i>
                    </h1>
                    <br>
                    <p>
                        To empower Central Luzon's communities through WimsNift, a comprehensive Information Management
                        System, fostering the preservation and sustainable management of native and indigenous fruit trees.
                        We strive to bridge traditional wisdom with cutting-edge technology, ensuring the conservation of
                        biodiversity. WimsNift is committed to providing accessible and user-friendly tools that enable
                        farmers, researchers, and enthusiasts to make informed decisions, leading to the cultivation and
                        propagation of diverse fruit tree species. Our mission extends to supporting local economies,
                        promoting environmental awareness, and contributing to the overall well-being of communities in
                        Central Luzon.
                    </p>
                </div>
                <div class="col-md-6">
                    <img class="img-fluid" src="{{ asset('img/farm/gardening.svg') }}" alt="gardening">
                </div>
            </div>

        </div>
        <center>
            <hr class="w-75">
        </center>
    </section>
    {{-- End Section 2 --}}

    {{-- Section 2 --}}
    <section class="bg-white py-2 py-md-5">
        <div class="container">
            <div class="row text-center pt-3" id="vision">
                <div class="col-md-6 order-lg-0 order-1">
                    <img class="img-fluid" src="{{ asset('img/farm/locate.svg') }}" alt="locate">
                </div>
                <div class="col-md-6 order-lg-1 order-0">
                    <h1 class="d-md-block text-primary font-weight-normal">
                        Our Vision <i class="fas fa-seedling ml-1"></i>
                    </h1> <br>
                    <p>
                        Through WimsNift, envision a future where the rich tapestry of Central Luzon's native and indigenous
                        fruit trees thrives. We aspire to be at the forefront of digital innovation in agriculture,
                        fostering a harmonious relationship between technology and nature. Our vision is to see communities
                        actively engaged in the preservation of their green heritage, with WimsNift serving as the beacon
                        for sustainable orchard management and the guardianship of Forestry Genebanks. We aim to cultivate a
                        community of stewards, connected by a shared commitment to biodiversity conservation, agricultural
                        resilience, and the intergenerational transmission of indigenous knowledge. WimsNift envisions a
                        landscape where every seed planted contributes not only to the abundance of fruit but also to the
                        flourishing of cultural and environmental sustainability in Central Luzon.
                    </p>
                </div>
            </div>

        </div>
        <center>
            <hr class="w-75">
        </center>
    </section>
    {{-- End Section 2 --}}
    
    {{-- Section 2.5 --}}
    <section class="bg-white py-2 py-md-5">
        <div class="container">
            <div class="row text-center pt-3" id="about">
                <div class="col-md-6">
                    <h1 class="d-md-block text-primary font-weight-normal">
                        About <i class="fas fa-seedling ml-1"></i>
                    </h1>
                    <br>
                    <p>
                        Welcome to WimsNift, your premier destination for sustainable agriculture and biodiversity conservation in Central Luzon. Our mission is clear: to empower communities through the innovative use of technology. We've developed a comprehensive Information Management System to preserve and sustainably manage native and indigenous fruit trees, blending traditional wisdom with cutting-edge technology to bridge the gap between the past and the future. Our commitment lies in providing accessible tools that empower farmers, researchers, and enthusiasts to make informed decisions, promoting ecological balance and enhancing agricultural productivity. But our mission extends beyond conservation; we believe in supporting local economies, promoting environmental awareness, and contributing to the overall well-being of communities. By harnessing technology and embracing sustainable practices, we aspire to create a brighter and more prosperous future for Central Luzon. Join us on our journey towards a greener, more sustainable region where together, we can make a difference.
                    </p>
                </div>
                <div class="col-md-6">
                    <img class="img-fluid" src="{{ asset('img/farm/gardening.svg') }}" alt="gardening">
                </div>
            </div>

        </div>
        <center>
            <hr class="w-75">
        </center>
    </section>
    {{-- End Section 2.5 --}}

    {{-- Section 3 --}}
    <section class="bg-white">
        <div class="container">
            <div class="row" id="contact">
                <div class="col-md-6 pr-md-5 aside-stretch py-5 choose d-none d-md-block">
                    <img class="img-fluid" src="{{ asset('img/main/section-3/contact.svg') }}" alt="contact">
                </div>
                <div class="col-md-6 py-0 py-md-5 pl-md-5">
                    <h1 class="mb-2 font-weight-normal text-primary">Get in Touch</h1>
                    <p>
                        Need help? Our team got you covered on your concerns or questions in mind.
                    </p>
                    <br>
                    <form action="/contact-us" method="POST" class="ftco-animate fadeInUp ftco-animated">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="name" placeholder="Full Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="email" placeholder="Email">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="phone" placeholder="Phone">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <grammarly-extension data-grammarly-shadow-root="true"
                                    style="position: absolute; top: 0px; left: 0px; pointer-events: none;" class="cGcvT">
                                </grammarly-extension>
                                <grammarly-extension data-grammarly-shadow-root="true"
                                    style="mix-blend-mode: darken; position: absolute; top: 0px; left: 0px; pointer-events: none;"
                                    class="cGcvT"></grammarly-extension>
                                <div class="form-group">
                                    <textarea name="message" id="" cols="30" rows="7" class="form-control" placeholder="Message"
                                        spellcheck="false"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary py-3 px-5">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    {{-- Section 3 --}}

    {{-- Section 4 --}}
    {{-- <section>
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1924.9503442115076!2d120.69981403877661!3d15.218600284485381!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3396efafe113cab5%3A0xcfe75c988ce07fa5!2sDepartment%20of%20Forestry%20and%20Agroforestry%20Building!5e0!3m2!1sen!2sph!4v1705545281213!5m2!1sen!2sph"
            width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section> --}}
    {{-- Section 4 --}}
@endsection

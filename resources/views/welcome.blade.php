<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Trizent Infratech</title>

    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>
    
    <div id="div_main">
        <div id="div_navBar">
            <img src="{{ asset('/images/com_logo_2.png') }}" alt="" id="img_logo">
            <div id="nav_items">
                <a href="#" class="nav_link">
                    <button class="nav_button">Home</button>
                </a>
                <a href="https://trizent.net/about/" class="nav_link">
                    <button class="nav_button">About</button>
                </a>
                <a href="https://trizent.net/services" class="nav_link">
                    <button class="nav_button">Services</button>
                </a>
                <a href="https://trizent.net/about/" class="nav_link">
                    <button class="nav_button">Products</button>
                </a>
                <a href="https://trizent.net/about/" class="nav_link">
                    <button class="nav_button">Partners</button>
                </a>
                <a href="https://trizent.net/about/" class="nav_link">
                    <button class="nav_button">Contact</button>
                </a>
            </div>
            <div>
                <a href="/login" class="nav_link">
                    <button class="nav_button">Login</button>
                </a>
            </div>
        </div>
    </div>

    <section class="section" id="sec_about">
        <div class="sec_row">
            <div class="col_text">
                <h4>About Trizent</h5>
                <p>
                    TRIZENT INFRATECH is a leading network management and IT infrastructure Company based in the UAE. 
                    We at Trizent remain the most competitive ICT solution provider, supporting customers ranging from small and medium organizations to large blue-chip companies. 
                    Driven by a customer-oriented approach with a focus on absolute standards of operational excellence… 
                    our experiences have made us develop better innovative solutions, and enabled us to comprehend the business processes and operational components in incredible detail.
                </p>
                <br>
                <p>
                    We have professionally managed various projects involving network solutions, security solutions, system solutions, and other technology-driven implementations. 
                    We are a company where professionals from both technical and functional fields group together with an objective of providing the most appropriate business solutions.
                </p>
            </div>
            <div class="col_image">
                <img src="{{ asset('/images/welcome/about_1.webp') }}" alt="image 1">
            </div>
        </div>

        <p>
            Our highly committed and skilled team of professionals will add value by proposing technically superior and commercially competitive solutions. 
            The company has been formed by a group of professionals having vivid experience and wide exposure in Information Technology & Automation Infrastructure. 
            With a combined team experience of more than 90 years, our dedicated team of professionals serve our clients with the utmost integrity and with an ambition of long-term relationships.
            <br>
            We aspire to position Trizent Infratech as the one of the most preferred “business transformation technology experts” for your organization.
        </p>

        <div class="sec_row">
            <div class="col_image">
                <img src="{{ asset('/images/welcome/about_2.webp') }}" alt="image 2">
            </div>
            <div class="col_text">
                <h4>Why Trizent Infratech?</h4>
                <p>
                    Our dedicated team of professionals serve our clients with the utmost integrity and with an ambition of long-term partnership. 
                    Along with a focus on the facilitation of our customers, we have made sure that they get the best possible IT support at the most affordable prices. 
                    We support and cover all types of software and hardware and do not limit ourselves to only a specific brand. We prefer working according to preference of our clients while providing support for their network and equipment, because after all client satisfaction is the primary concern for us at Trizent Infratech.
                </p>
                <br>
                <p>
                    Our core values do more than sound nice; they drive our business, guide our hiring, and ensure we're made of the right people. 
                    Being selective leads to higher client satisfaction.
                </p>
            </div>
            
        </div>
    </section>

    <section class="section" id="sec_footer">
        <div class="sec_row" id="div_footer">
            <h5>Trizent Infratech</h5>
            <p>info@trizentinfratech.com</p>
            <p>+971 52 756 2007</p>
        </div>
    </section>
    
</body>
</html>
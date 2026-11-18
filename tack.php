<?php

// Kontrollera att formuläret har skickats med POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Hämta information från kontaktformuläret
    $name = htmlspecialchars($_POST["name"] ?? "", ENT_QUOTES, "UTF-8");
    $email = htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8");
    $phone = htmlspecialchars($_POST["phone"] ?? "", ENT_QUOTES, "UTF-8");
    $subject = htmlspecialchars($_POST["subject"] ?? "", ENT_QUOTES, "UTF-8");
    $contactMethod = htmlspecialchars($_POST["contact-method"] ?? "", ENT_QUOTES, "UTF-8");
    $message = htmlspecialchars($_POST["message"] ?? "", ENT_QUOTES, "UTF-8");

} else {

    // Om någon öppnar sidan direkt
    echo "Du måste skicka formuläret först.";
    exit;

}

?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Bekräftelse på att ditt kontaktformulär har skickats.">

    <title>Tack för ditt meddelande – Alidin Herzada</title>

    <link rel="stylesheet" href="css/style.css">

    <script src="js/script.js" defer></script>
</head>

<body>

    <!-- Här börjar sidans översta del. -->
    <header class="header">

            <!-- Här finns webbplatsens meny. -->
        <nav class="header__nav" aria-label="Huvudmeny">

            <!-- Här samlar vi alla menyval i en lista. -->
            <ul class="header__nav-list">

                <li class="header__nav-item">
                    <a class="header__nav-link" href="index.html">
                        Startsida
                    </a>
                </li>

                <li class="header__nav-item">
                    <a class="header__nav-link" href="minsida.html">
                        Om mig
                    </a>
                </li>

                <li class="header__nav-item">
                    <a class="header__nav-link" href="kompetens.html">
                        Mina kompetenser
                    </a>
                </li>

                <li class="header__nav-item">
                    <a class="header__nav-link" href="utbildning.html">
                        Mina utbildningar
                    </a>
                </li>

                <li class="header__nav-item">
                    <a class="header__nav-link" href="projekt.html">
                        Mina projekt
                    </a>
                </li>
                                
                <li class="header__nav-item">
                    <a class="header__nav-link" href="certifikat.html">
                        Mina certifikat
                    </a>
                </li>

                <li class="header__nav-item">
                    <a class="header__nav-link" href="kontakt.html">
                        Kontakta mig
                    </a>
                </li>

            </ul>

        </nav>

        <h1 class="header__title">
            Tack för ditt meddelande!
        </h1>

    </header>

    <main class="main">

        <section class="thank-you" aria-labelledby="confirmation-title">

            <h2 class="thank-you__heading" id="confirmation-title">
                Meddelandet har tagits emot
            </h2>

            <p class="thank-you__text">
                Hej <?php echo $name; ?>!
            </p>

            <p class="thank-you__text">
                Tack för att du kontaktade mig. Här är en sammanfattning av dina uppgifter:
            </p>

            <dl class="thank-you__details">

                <dt>Namn:</dt>
                <dd><?php echo $name; ?></dd>

                <dt>E-post:</dt>
                <dd><?php echo $email; ?></dd>

                <dt>Telefonnummer:</dt>
                <dd><?php echo $phone; ?></dd>

                <dt>Ämne:</dt>
                <dd><?php echo $subject; ?></dd>

                <dt>Önskad kontaktmetod:</dt>
                <dd><?php echo $contactMethod; ?></dd>

                <dt>Meddelande:</dt>
                <dd><?php echo nl2br($message); ?></dd>

            </dl>

            <a class="thank-you__link" href="index.html">
                Tillbaka till startsidan
            </a>

        </section>

    </main>

    <footer class="footer">
        <p class="footer__text">
            Digitalt portfolio – Skolprojekt 2026
        </p>
    </footer>

</body>
</html>

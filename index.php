<?php
/*
    Name: Gian Pangilinan
    Course/Year: BSIT – 3rd Year
    Subject: DWEB
    Activity: Philippine Holidays 2026
*/

date_default_timezone_set("Asia/Manila");

/* NATIONAL HOLIDAYS */
$nationalHolidays = [
    ["2026-01-01", "New Year's Day", "newyear.png"],
    ["2026-04-09", "Araw ng Kagitingan", "valor.png"],
    ["2026-05-01", "Labor Day", "labor.png"],
    ["2026-06-12", "Independence Day", "independence.png"],
    ["2026-08-31", "National Heroes Day", "heroes.png"],
    ["2026-11-30", "Bonifacio Day", "bonifacio.png"],
    ["2026-12-25", "Christmas Day", "christmas.png"],
    ["2026-12-30", "Rizal Day", "rizal.png"]
];

/* LOCAL / SPECIAL HOLIDAYS */
$localHolidays = [
    ["2026-01-09", "Sinulog Festival Cebu City", "sinulog.png"],
    ["2026-01-16", "Ati-Atihan Festival Kalibo, Aklan", "atiatihan.png"],
    ["2026-02-21", "Panagbenga Festival Baguio City", "panagbenga.png"],
    ["2026-05-15", "Pahiyas Festival Lucban, Quezon", "pahiyas.png"],
    ["2026-05-22", "Obando Fertility Rites Bulacan", "obando.png"],
    ["2026-06-24", "San Juan Festival San Juan City", "sanjuan.png"],
    ["2026-08-19", "Kadayawan Festival Davao City", "kadayawan.png"],
    ["2026-10-18", "MassKara Festival Bacolod City", "masskara.png"]
];

/* Current Date & Time (used now) */
$currentDateTime = date("F d, Y | h:i:s A");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Philippine Holidays 2026</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <header>
        <h1>PHILIPPINE HOLIDAYS 2026</h1>
        <div class="updated">
           <div class="updated">
    Updated: <span id="updatedTime"></span>
</div>

        </div>
    </header>

    <!-- NATIONAL HOLIDAYS -->
    <section>
        <h2 class="section-title">NATIONAL HOLIDAYS</h2>
        <div class="holiday-grid">
            <?php foreach ($nationalHolidays as $holiday): ?>
                <?php
                    $date = date("M d", strtotime($holiday[0]));
                    $day = date("l", strtotime($holiday[0]));
                ?>
                <div class="holiday-card">
                    <h2><?php echo strtoupper($date); ?></h2>
                    <h4><?php echo strtoupper($day); ?></h4>
                    <img src="images/<?php echo $holiday[2]; ?>" alt="<?php echo $holiday[1]; ?>">
                    <p><?php echo strtoupper($holiday[1]); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- LOCAL / SPECIAL HOLIDAYS -->
    <section>
        <h2 class="section-title">LOCAL / SPECIAL HOLIDAYS</h2>
        <div class="holiday-grid">
            <?php foreach ($localHolidays as $holiday): ?>
                <?php
                    $date = date("M d", strtotime($holiday[0]));
                    $day = date("l", strtotime($holiday[0]));
                ?>
                <div class="holiday-card special">
                    <h2><?php echo strtoupper($date); ?></h2>
                    <h4><?php echo strtoupper($day); ?></h4>
                    <img src="images/<?php echo $holiday[2]; ?>" alt="<?php echo $holiday[1]; ?>">
                    <p><?php echo strtoupper($holiday[1]); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <footer>
        <div class="zones">
            <p>🇵🇭 Manila: <span id="manilaClock"></span></p>
            <p>🇬🇧 London: <span id="londonClock"></span></p>
            <p>🇯🇵 Tokyo: <span id="tokyoClock"></span></p>
        </div>
        <p class="creator">Created by: <strong>Gian Pangilinan</strong></p>
    </footer>

</div>

<script>
function updateClock() {
    var manila = new Date().toLocaleTimeString("en-US", {hour: '2-digit', minute:'2-digit', second:'2-digit', hour12:true, timeZone:"Asia/Manila"});
    var london = new Date().toLocaleTimeString("en-US", {hour: '2-digit', minute:'2-digit', second:'2-digit', hour12:true, timeZone:"Europe/London"});
    var tokyo = new Date().toLocaleTimeString("en-US", {hour: '2-digit', minute:'2-digit', second:'2-digit', hour12:true, timeZone:"Asia/Tokyo"});

    document.getElementById("manilaClock").innerText = manila;
    document.getElementById("londonClock").innerText = london;
    document.getElementById("tokyoClock").innerText = tokyo;
}

function updateUpdatedTime() {
    var updated = new Date().toLocaleString("en-US", {dateStyle: "medium", timeStyle: "medium", timeZone: "Asia/Manila"});
    document.getElementById("updatedTime").innerText = updated;
}

// run once
updateClock();
updateUpdatedTime();

// update every second
setInterval(function() {
    updateClock();
    updateUpdatedTime();
}, 1000);
</script>


</body>
</html>

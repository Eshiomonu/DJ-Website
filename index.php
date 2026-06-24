<?php
// ============================================================
//  DJ YUNGBEAT — THE PLUG BOI | Official Website
// ============================================================
$page_title      = "DJ Yungbeat The Plug Boi | Official Website";
$whatsapp_number = "2348000000000";   // ← digits only, no + sign
$booking_email   = "bookings@yungbeat.com"; // ← your real email here

// ── PHPMailer via CDN not available; use PHP mail() with fallback ──
// For production, swap mail() with PHPMailer/SMTP (composer)
function send_booking_mail($to, $data) {
    $subject = "🎧 New Booking Request — " . $data['event_type'] . " | DJ Yungbeat";
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: DJ Yungbeat Website <noreply@yungbeat.com>\r\n";
    $headers .= "Reply-To: " . $data['email'] . "\r\n";
    $body = "
    <html><body style='font-family:Arial,sans-serif;background:#111;color:#fff;padding:30px;'>
    <div style='max-width:600px;margin:auto;border:1px solid #333;border-radius:8px;overflow:hidden;'>
      <div style='background:linear-gradient(135deg,#C0001A,#FF6B00,#F5A800);padding:24px;text-align:center;'>
        <h1 style='font-size:26px;letter-spacing:3px;margin:0;color:#fff;'>NEW BOOKING REQUEST</h1>
        <p style='margin:6px 0 0;color:rgba(255,255,255,0.8);font-size:14px;letter-spacing:2px;'>DJ YUNGBEAT THE PLUG BOI</p>
      </div>
      <div style='padding:30px;background:#1a1a1a;'>
        <table style='width:100%;border-collapse:collapse;'>
          <tr><td style='padding:10px 0;border-bottom:1px solid #333;color:#888;width:140px;font-size:13px;letter-spacing:1px;text-transform:uppercase;'>Name</td><td style='padding:10px 0;border-bottom:1px solid #333;color:#fff;font-weight:600;'>" . $data['name'] . "</td></tr>
          <tr><td style='padding:10px 0;border-bottom:1px solid #333;color:#888;font-size:13px;letter-spacing:1px;text-transform:uppercase;'>Email</td><td style='padding:10px 0;border-bottom:1px solid #333;color:#fff;'>" . $data['email'] . "</td></tr>
          <tr><td style='padding:10px 0;border-bottom:1px solid #333;color:#888;font-size:13px;letter-spacing:1px;text-transform:uppercase;'>Phone</td><td style='padding:10px 0;border-bottom:1px solid #333;color:#fff;'>" . $data['phone'] . "</td></tr>
          <tr><td style='padding:10px 0;border-bottom:1px solid #333;color:#888;font-size:13px;letter-spacing:1px;text-transform:uppercase;'>Event Type</td><td style='padding:10px 0;border-bottom:1px solid #333;'><span style='background:linear-gradient(135deg,#C0001A,#FF6B00);color:#fff;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:700;letter-spacing:1px;'>" . $data['event_type'] . "</span></td></tr>
          <tr><td style='padding:10px 0;border-bottom:1px solid #333;color:#888;font-size:13px;letter-spacing:1px;text-transform:uppercase;'>Event Date</td><td style='padding:10px 0;border-bottom:1px solid #333;color:#fff;'>" . $data['event_date'] . "</td></tr>
          <tr><td style='padding:10px 0;border-bottom:1px solid #333;color:#888;font-size:13px;letter-spacing:1px;text-transform:uppercase;'>Location</td><td style='padding:10px 0;border-bottom:1px solid #333;color:#fff;'>" . $data['location'] . "</td></tr>
          <tr><td style='padding:10px 0;color:#888;font-size:13px;letter-spacing:1px;text-transform:uppercase;vertical-align:top;padding-top:14px;'>Details</td><td style='padding:10px 0;color:#ddd;line-height:1.7;padding-top:14px;'>" . nl2br($data['message']) . "</td></tr>
        </table>
      </div>
      <div style='background:#111;padding:16px 30px;text-align:center;font-size:12px;color:#555;letter-spacing:1px;'>
        Sent from yungbeat.com booking form
      </div>
    </div></body></html>";
    return mail($to, $subject, $body, $headers);
}

// ── Form Handlers ──
$booking_status = "";
$contact_status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // BOOKING FORM
    if (isset($_POST['booking_form'])) {
        $bd = [
            'name'       => htmlspecialchars(trim($_POST['name'] ?? '')),
            'email'      => htmlspecialchars(trim($_POST['email'] ?? '')),
            'phone'      => htmlspecialchars(trim($_POST['phone'] ?? '')),
            'event_type' => htmlspecialchars(trim($_POST['event_type'] ?? '')),
            'event_date' => htmlspecialchars(trim($_POST['event_date'] ?? '')),
            'location'   => htmlspecialchars(trim($_POST['location'] ?? '')),
            'message'    => htmlspecialchars(trim($_POST['message'] ?? '')),
        ];
        // Send email
        send_booking_mail($booking_email, $bd);
        // Build WhatsApp redirect URL
        $wa_text = urlencode(
            "🎧 *NEW BOOKING REQUEST*\n\n" .
            "👤 *Name:* {$bd['name']}\n" .
            "📧 *Email:* {$bd['email']}\n" .
            "📞 *Phone:* {$bd['phone']}\n" .
            "🎉 *Event:* {$bd['event_type']}\n" .
            "📅 *Date:* {$bd['event_date']}\n" .
            "📍 *Location:* {$bd['location']}\n" .
            "💬 *Details:* {$bd['message']}"
        );
        $booking_status = "success";
        $wa_redirect = "https://wa.me/{$whatsapp_number}?text={$wa_text}";
    }
    // CONTACT FORM
    if (isset($_POST['contact_form'])) {
        $contact_status = "success";
    }
}

// ── Mixtapes ──
$mixtapes = [
    ["title"=>"Street Anthems Vol. 3","year"=>"2024","cover"=>"https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=400&q=80","spotify"=>"https://open.spotify.com/","audiomack"=>"https://audiomack.com/","boomplay"=>"https://www.boomplay.com/","description"=>"The hottest street bangers curated for the culture."],
    ["title"=>"Afrobeats Takeover","year"=>"2024","cover"=>"https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=400&q=80","spotify"=>"https://open.spotify.com/","audiomack"=>"https://audiomack.com/","boomplay"=>"https://www.boomplay.com/","description"=>"Pure Afrobeats energy — nonstop vibes from Lagos to the world."],
    ["title"=>"Night Frequency","year"=>"2023","cover"=>"https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?w=400&q=80","spotify"=>"https://open.spotify.com/","audiomack"=>"https://audiomack.com/","boomplay"=>"https://www.boomplay.com/","description"=>"Late-night frequencies for when the city never sleeps."],
    ["title"=>"Plug Season","year"=>"2023","cover"=>"https://images.unsplash.com/photo-1571330735066-03aaa9429d89?w=400&q=80","spotify"=>"https://open.spotify.com/","audiomack"=>"https://audiomack.com/","boomplay"=>"https://www.boomplay.com/","description"=>"The Plug Boi delivers — every track handpicked and certified."],
    ["title"=>"Lagos 2 London","year"=>"2022","cover"=>"https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?w=400&q=80","spotify"=>"https://open.spotify.com/","audiomack"=>"https://audiomack.com/","boomplay"=>"https://www.boomplay.com/","description"=>"A transatlantic sound journey — Afrobeats meets UK energy."],
    ["title"=>"Amapiano Madness","year"=>"2022","cover"=>"https://images.unsplash.com/photo-1614680376573-df3480f0c6ff?w=400&q=80","spotify"=>"https://open.spotify.com/","audiomack"=>"https://audiomack.com/","boomplay"=>"https://www.boomplay.com/","description"=>"The log drums go crazy. Amapiano certified, Plug Boi approved."],
    ["title"=>"The First Plug","year"=>"2021","cover"=>"https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=400&q=80","spotify"=>"https://open.spotify.com/","audiomack"=>"https://audiomack.com/","boomplay"=>"https://www.boomplay.com/","description"=>"Where it all started — the debut that announced a new era."],
    ["title"=>"Plug Reloaded","year"=>"2021","cover"=>"https://images.unsplash.com/photo-1516280440614-37939bbacd81?w=400&q=80","spotify"=>"https://open.spotify.com/","audiomack"=>"https://audiomack.com/","boomplay"=>"https://www.boomplay.com/","description"=>"Bigger, harder, louder. The follow-up that exceeded the original."],
];

// ── Projects ──
$projects = [
    ["title"=>"Lagos Vibes Festival","type"=>"Live Performance","date"=>"March 2024","image"=>"https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?w=600&q=80","desc"=>"Headlining set at one of Lagos's biggest outdoor festivals — 5,000+ in attendance."],
    ["title"=>"Club Quilox Residency","type"=>"Club Residency","date"=>"2023 – 2024","image"=>"https://images.unsplash.com/photo-1429514513361-8fa32282fd5f?w=600&q=80","desc"=>"Weekly Friday night residency bringing the heat to VGC's premier nightspot."],
    ["title"=>"Afrobeats Connect London","type"=>"International","date"=>"Nov 2023","image"=>"https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=600&q=80","desc"=>"Represented Nigeria at the Afrobeats Connect festival in London — 90-minute set."],
    ["title"=>"MTN Pulse Campus Tour","type"=>"Brand Event","date"=>"Sept 2023","image"=>"https://images.unsplash.com/photo-1501386761578-eaa54b698a82?w=600&q=80","desc"=>"Official DJ for the nationwide MTN Pulse campus activation tour across 8 universities."],
    ["title"=>"Hennessy Artistry","type"=>"Brand Event","date"=>"July 2023","image"=>"https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=600&q=80","desc"=>"Opened for headlining acts at the iconic Hennessy Artistry concert series."],
    ["title"=>"New Year Explosion 2024","type"=>"Private Event","date"=>"Dec 2023","image"=>"https://images.unsplash.com/photo-1551524559-8af4e6624178?w=600&q=80","desc"=>"Exclusive countdown party DJ set — 500 guests, 6-hour non-stop session."],
    ["title"=>"Davido After Party","type"=>"Artist Event","date"=>"Oct 2023","image"=>"https://images.unsplash.com/photo-1524368535928-5b5e00ddc76b?w=600&q=80","desc"=>"Official DJ for the official Davido concert after-party in Lagos, Eko Hotel."],
    ["title"=>"Glo CAF Awards Gala","type"=>"Corporate Event","date"=>"Aug 2023","image"=>"https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=600&q=80","desc"=>"Selected as the official DJ for the prestigious Glo CAF Awards gala dinner."],
    ["title"=>"Detty December Pool Party","type"=>"Seasonal Event","date"=>"Dec 2022","image"=>"https://images.unsplash.com/photo-1574610758891-2a6c8c99a1d5?w=600&q=80","desc"=>"The biggest Detty December pool party — over 1,200 guests, 8-hour set."],
    ["title"=>"Radio Plug Mix — Beat FM","type"=>"Radio Feature","date"=>"Ongoing","image"=>"https://images.unsplash.com/photo-1478737270197-b38a3c9b4c1e?w=600&q=80","desc"=>"Monthly guest mix slot on Beat FM Lagos 99.9 — reaching over 2 million listeners."],
    ["title"=>"Burna Boy Tour — Support","type"=>"International Tour","date"=>"June 2023","image"=>"https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=600&q=80","desc"=>"Warm-up DJ for selected African Giant tour dates across West Africa."],
    ["title"=>"Naija Sounds Dubai","type"=>"International","date"=>"Feb 2023","image"=>"https://images.unsplash.com/photo-1546552768-9e3a94b38a59?w=600&q=80","desc"=>"Lagos to Dubai — representing the culture at Naija Sounds Dubai Night."],
];

// ── Gallery Images ──
$gallery = [
    ["src"=>"https://images.unsplash.com/photo-1571330735066-03aaa9429d89?w=600&q=80","caption"=>"Lagos Vibes Festival 2024"],
    ["src"=>"https://images.unsplash.com/photo-1429514513361-8fa32282fd5f?w=600&q=80","caption"=>"Club Quilox Residency"],
    ["src"=>"https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=600&q=80","caption"=>"Afrobeats Connect London"],
    ["src"=>"https://images.unsplash.com/photo-1501386761578-eaa54b698a82?w=600&q=80","caption"=>"MTN Campus Tour"],
    ["src"=>"https://images.unsplash.com/photo-1524368535928-5b5e00ddc76b?w=600&q=80","caption"=>"Davido After Party"],
    ["src"=>"https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=600&q=80","caption"=>"Hennessy Artistry"],
    ["src"=>"https://images.unsplash.com/photo-1551524559-8af4e6624178?w=600&q=80","caption"=>"NYE 2024"],
    ["src"=>"https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?w=600&q=80","caption"=>"Festival Crowd"],
    ["src"=>"https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=600&q=80","caption"=>"CAF Awards Gala"],
    ["src"=>"https://images.unsplash.com/photo-1478737270197-b38a3c9b4c1e?w=600&q=80","caption"=>"Beat FM Studio"],
    ["src"=>"https://images.unsplash.com/photo-1574610758891-2a6c8c99a1d5?w=600&q=80","caption"=>"Detty December Pool Party"],
    ["src"=>"https://images.unsplash.com/photo-1546552768-9e3a94b38a59?w=600&q=80","caption"=>"Naija Sounds Dubai"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300&family=Barlow+Condensed:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<style>
:root{
  --crimson:#C0001A;--scarlet:#E8001F;--gold:#F5A800;--amber:#FF6B00;
  --dark:#0A0A0A;--dark-2:#111111;--dark-3:#1A1A1A;--dark-4:#222222;
  --muted:#888;
  --fire:linear-gradient(135deg,#C0001A 0%,#FF6B00 50%,#F5A800 100%);
  --fire-r:linear-gradient(135deg,#F5A800 0%,#FF6B00 50%,#C0001A 100%);
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Barlow',sans-serif;background:var(--dark);color:#fff;overflow-x:hidden}
::-webkit-scrollbar{width:4px}
::-webkit-scrollbar-track{background:var(--dark)}
::-webkit-scrollbar-thumb{background:var(--fire);border-radius:2px}
.df{font-family:'Bebas Neue',sans-serif;letter-spacing:2px}
.cd{font-family:'Barlow Condensed',sans-serif}
.gt{background:var(--fire);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}

/* NAVBAR */
#navbar{background:rgba(10,10,10,0);backdrop-filter:blur(0);transition:all .4s;padding:20px 0}
#navbar.scrolled{background:rgba(10,10,10,.96);backdrop-filter:blur(20px);padding:12px 0;border-bottom:1px solid rgba(255,107,0,.2)}
.navbar-brand img{height:54px;transition:transform .3s}
.navbar-brand:hover img{transform:scale(1.05)}
.nav-link{color:rgba(255,255,255,.75)!important;font-family:'Barlow Condensed',sans-serif;font-weight:600;font-size:.9rem;letter-spacing:1.5px;text-transform:uppercase;padding:8px 14px!important;position:relative;transition:color .3s}
.nav-link::after{content:'';position:absolute;bottom:0;left:50%;width:0;height:2px;background:var(--fire);transition:all .3s;transform:translateX(-50%)}
.nav-link:hover,.nav-link.active{color:#fff!important}
.nav-link:hover::after,.nav-link.active::after{width:60%}
.navbar-toggler{border-color:var(--amber)}
.navbar-toggler-icon{filter:invert(1)}

/* HERO */
#hero{min-height:100vh;background:var(--dark);position:relative;display:flex;align-items:center;overflow:hidden}
.hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(255,107,0,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,107,0,.04) 1px,transparent 1px);background-size:60px 60px;animation:gp 6s ease-in-out infinite}
@keyframes gp{0%,100%{opacity:.5}50%{opacity:1}}
.glow{position:absolute;border-radius:50%;filter:blur(120px);pointer-events:none}
.g1{width:600px;height:600px;background:radial-gradient(circle,rgba(192,0,26,.25),transparent 70%);top:-100px;right:-100px;animation:gf 8s ease-in-out infinite}
.g2{width:400px;height:400px;background:radial-gradient(circle,rgba(245,168,0,.15),transparent 70%);bottom:-50px;left:10%;animation:gf 10s ease-in-out infinite reverse}
@keyframes gf{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(30px,-40px) scale(1.05)}66%{transform:translate(-20px,20px) scale(.95)}}
.hero-logo{width:min(380px,85vw);filter:drop-shadow(0 0 60px rgba(255,107,0,.4));animation:lp 4s ease-in-out infinite}
@keyframes lp{0%,100%{filter:drop-shadow(0 0 60px rgba(255,107,0,.4))}50%{filter:drop-shadow(0 0 100px rgba(255,107,0,.7))}}
.ring{position:absolute;border-radius:50%;border:1px solid rgba(255,107,0,.2);animation:re 3s ease-out infinite}
.ring:nth-child(1){width:420px;height:420px;top:50%;left:50%;transform:translate(-50%,-50%);animation-delay:0s}
.ring:nth-child(2){width:540px;height:540px;top:50%;left:50%;transform:translate(-50%,-50%);animation-delay:1s}
.ring:nth-child(3){width:660px;height:660px;top:50%;left:50%;transform:translate(-50%,-50%);animation-delay:2s}
@keyframes re{0%{opacity:.6;transform:translate(-50%,-50%) scale(.85)}100%{opacity:0;transform:translate(-50%,-50%) scale(1.2)}}
.hero-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(3rem,8vw,6.5rem);line-height:.95;letter-spacing:3px}
.hero-sub{font-family:'Barlow Condensed',sans-serif;font-size:clamp(1rem,2.5vw,1.3rem);font-weight:600;letter-spacing:6px;text-transform:uppercase;color:var(--amber)}
.hero-desc{font-size:1.05rem;color:rgba(255,255,255,.65);max-width:480px;line-height:1.7}
.stat-num{font-family:'Bebas Neue',sans-serif;font-size:2.5rem;background:var(--fire);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.stat-lbl{font-size:.7rem;letter-spacing:2px;color:var(--muted);text-transform:uppercase}

/* BUTTONS */
.btn-fire{background:var(--fire);color:#fff!important;border:none;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.9rem;letter-spacing:2px;text-transform:uppercase;padding:14px 36px;border-radius:2px;position:relative;overflow:hidden;transition:all .3s;text-decoration:none;display:inline-block}
.btn-fire::before{content:'';position:absolute;inset:0;background:rgba(255,255,255,.1);transform:translateX(-100%);transition:transform .4s}
.btn-fire:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(255,107,0,.5)}
.btn-fire:hover::before{transform:translateX(0)}
.btn-of{background:transparent;color:var(--amber)!important;border:1px solid var(--amber);font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.9rem;letter-spacing:2px;text-transform:uppercase;padding:13px 36px;border-radius:2px;transition:all .3s;text-decoration:none;display:inline-block}
.btn-of:hover{background:var(--fire);border-color:transparent;color:#fff!important;transform:translateY(-2px);box-shadow:0 8px 30px rgba(255,107,0,.4)}

/* SECTIONS */
section{padding:100px 0}
.sec-lbl{font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.75rem;letter-spacing:5px;text-transform:uppercase;color:var(--amber);display:flex;align-items:center;gap:12px;margin-bottom:14px}
.sec-lbl::before{content:'';width:30px;height:2px;background:var(--fire)}
.sec-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(2.8rem,6vw,4.5rem);letter-spacing:2px;line-height:1}
.fire-div{width:60px;height:3px;background:var(--fire);margin:20px 0}

/* TICKER */
.ticker-wrap{background:var(--fire);overflow:hidden;padding:12px 0}
.ticker-content{display:flex;white-space:nowrap;animation:tk 35s linear infinite}
.tick-item{font-family:'Bebas Neue',sans-serif;font-size:1rem;letter-spacing:4px;padding:0 40px;color:rgba(255,255,255,.85)}
.tick-dot{color:rgba(255,255,255,.4)}
@keyframes tk{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}

/* ABOUT */
#about{background:var(--dark-2)}
.about-frame{position:relative;display:inline-block}
.about-frame img{width:100%;max-width:420px;border-radius:4px;filter:grayscale(20%);transition:filter .4s}
.about-frame:hover img{filter:grayscale(0%)}
.about-border{position:absolute;inset:-12px;border-radius:4px;border:2px solid transparent;background:linear-gradient(var(--dark-2),var(--dark-2)) padding-box,var(--fire) border-box;pointer-events:none}
.skill-lbl{font-size:.8rem;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.7);margin-bottom:6px}
.skill-track{height:4px;background:rgba(255,255,255,.08);border-radius:2px;overflow:hidden}
.skill-fill{height:100%;background:var(--fire);border-radius:2px;width:0;transition:width 1.5s cubic-bezier(.25,1,.5,1)}
.timeline{position:relative;padding-left:24px}
.timeline::before{content:'';position:absolute;left:0;top:0;bottom:0;width:2px;background:linear-gradient(180deg,#C0001A,#FF6B00,#F5A800)}
.tl-item{position:relative;margin-bottom:24px}
.tl-item::before{content:'';position:absolute;left:-28px;top:6px;width:10px;height:10px;border-radius:50%;background:var(--fire);box-shadow:0 0 10px rgba(255,107,0,.5)}
.tl-year{font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.75rem;letter-spacing:2px;color:var(--amber);text-transform:uppercase}
.tl-title{font-family:'Bebas Neue',sans-serif;font-size:1.1rem;letter-spacing:1px}
.tl-desc{font-size:.85rem;color:var(--muted);line-height:1.6}

/* MIXTAPES */
#mixtapes{background:var(--dark)}
.mix-card{background:var(--dark-3);border:1px solid rgba(255,255,255,.06);border-radius:4px;overflow:hidden;transition:all .4s cubic-bezier(.25,1,.5,1);cursor:pointer;height:100%}
.mix-card:hover{transform:translateY(-8px);border-color:rgba(255,107,0,.4);box-shadow:0 20px 60px rgba(0,0,0,.5),0 0 30px rgba(255,107,0,.15)}
.mix-img{position:relative;overflow:hidden}
.mix-img img{width:100%;height:230px;object-fit:cover;transition:transform .6s;filter:brightness(.85)}
.mix-card:hover .mix-img img{transform:scale(1.08);filter:brightness(1)}
.mix-overlay{position:absolute;inset:0;background:linear-gradient(180deg,transparent 30%,rgba(0,0,0,.8) 100%)}
.mix-yr{position:absolute;top:12px;right:12px;background:var(--fire);font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.7rem;letter-spacing:2px;padding:3px 9px;border-radius:2px}
.play-btn{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) scale(0);width:58px;height:58px;background:var(--fire);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.3rem;transition:transform .3s cubic-bezier(.34,1.56,.64,1);box-shadow:0 0 30px rgba(255,107,0,.5)}
.mix-card:hover .play-btn{transform:translate(-50%,-50%) scale(1)}
.mix-body{padding:18px}
.mix-title{font-family:'Bebas Neue',sans-serif;font-size:1.3rem;letter-spacing:1px;margin-bottom:6px}
.mix-desc{font-size:.83rem;color:var(--muted);margin-bottom:14px;line-height:1.5}
.stream-links{display:flex;gap:6px;flex-wrap:wrap}
.s-btn{display:flex;align-items:center;gap:5px;padding:5px 10px;border-radius:2px;font-family:'Barlow Condensed',sans-serif;font-weight:600;font-size:.7rem;letter-spacing:1px;text-transform:uppercase;text-decoration:none;border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.65);transition:all .3s}
.s-btn:hover{border-color:var(--amber);color:var(--amber)}
.s-btn.sp:hover{border-color:#1DB954;color:#1DB954}
.s-btn.bm:hover{border-color:#FF4D00;color:#FF4D00}

/* GALLERY */
#gallery{background:var(--dark-2)}
.gal-filter{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:36px;justify-content:center}
.gal-filter-btn{font-family:'Barlow Condensed',sans-serif;font-weight:600;font-size:.8rem;letter-spacing:2px;text-transform:uppercase;padding:8px 20px;border-radius:2px;border:1px solid rgba(255,255,255,.12);background:transparent;color:rgba(255,255,255,.6);cursor:pointer;transition:all .3s}
.gal-filter-btn.active,.gal-filter-btn:hover{background:var(--fire);border-color:transparent;color:#fff}
.gal-grid{columns:3;column-gap:12px}
@media(max-width:768px){.gal-grid{columns:2}}
@media(max-width:480px){.gal-grid{columns:1}}
.gal-item{break-inside:avoid;margin-bottom:12px;position:relative;overflow:hidden;border-radius:4px;cursor:pointer}
.gal-item img{width:100%;display:block;transition:transform .5s;filter:brightness(.8)}
.gal-item:hover img{transform:scale(1.06);filter:brightness(1)}
.gal-overlay{position:absolute;inset:0;background:linear-gradient(180deg,transparent 50%,rgba(0,0,0,.85) 100%);opacity:0;transition:opacity .3s;display:flex;align-items:flex-end;padding:16px}
.gal-item:hover .gal-overlay{opacity:1}
.gal-caption{font-family:'Barlow Condensed',sans-serif;font-weight:600;font-size:.85rem;letter-spacing:1px;text-transform:uppercase;color:#fff}

/* LIGHTBOX */
.lightbox{display:none;position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:9999;align-items:center;justify-content:center;padding:20px}
.lightbox.open{display:flex}
.lb-inner{position:relative;max-width:900px;width:100%}
.lb-inner img{width:100%;border-radius:4px;max-height:80vh;object-fit:contain}
.lb-close{position:absolute;top:-40px;right:0;background:none;border:none;color:#fff;font-size:1.5rem;cursor:pointer;opacity:.7;transition:opacity .3s}
.lb-close:hover{opacity:1}
.lb-cap{text-align:center;margin-top:12px;font-family:'Barlow Condensed',sans-serif;letter-spacing:2px;font-size:.85rem;color:rgba(255,255,255,.6);text-transform:uppercase}

/* PROJECTS */
#projects{background:var(--dark)}
.proj-card{background:var(--dark-3);border:1px solid rgba(255,255,255,.06);border-radius:4px;overflow:hidden;transition:all .4s;height:100%}
.proj-card:hover{transform:translateY(-6px);border-color:rgba(255,107,0,.35);box-shadow:0 16px 50px rgba(0,0,0,.5)}
.proj-img{width:100%;height:200px;object-fit:cover;transition:transform .6s;filter:brightness(.8) saturate(.8)}
.proj-card:hover .proj-img{transform:scale(1.06);filter:brightness(.9) saturate(1)}
.proj-type{font-family:'Barlow Condensed',sans-serif;font-size:.7rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--amber)}
.proj-title{font-family:'Bebas Neue',sans-serif;font-size:1.3rem;letter-spacing:1px}
.proj-date{font-size:.78rem;color:var(--muted)}
.proj-badge{padding:4px 10px;border-radius:2px;font-family:'Barlow Condensed',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;background:rgba(255,107,0,.1);border:1px solid rgba(255,107,0,.3);color:var(--amber)}

/* BOOKING */
#booking{background:var(--dark-2);position:relative;overflow:hidden}
#booking::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 80% 50%,rgba(192,0,26,.1),transparent 60%),radial-gradient(ellipse at 20% 80%,rgba(245,168,0,.07),transparent 50%);pointer-events:none}
.book-type{background:var(--dark-3);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.6);font-family:'Barlow Condensed',sans-serif;font-weight:600;font-size:.85rem;letter-spacing:1.5px;text-transform:uppercase;padding:12px 18px;border-radius:2px;cursor:pointer;transition:all .3s;text-align:center}
.book-type:hover,.book-type.active{background:var(--fire);border-color:transparent;color:#fff}
.form-box{background:var(--dark-3);border:1px solid rgba(255,255,255,.08);border-radius:4px;padding:40px}
.form-control,.form-select{background:rgba(255,255,255,.04)!important;border:1px solid rgba(255,255,255,.1)!important;color:#fff!important;border-radius:2px!important;padding:14px 18px!important;font-family:'Barlow',sans-serif!important;transition:border-color .3s!important}
.form-control:focus,.form-select:focus{border-color:var(--amber)!important;box-shadow:0 0 0 3px rgba(245,168,0,.1)!important}
.form-control::placeholder{color:rgba(255,255,255,.3)!important}
.form-select option{background:var(--dark-3)}
.form-label{font-family:'Barlow Condensed',sans-serif;font-weight:600;font-size:.8rem;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.6);margin-bottom:8px}
.wa-book-btn{background:#25D366;color:#fff!important;border:none;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.9rem;letter-spacing:2px;text-transform:uppercase;padding:14px 32px;border-radius:2px;transition:all .3s;display:inline-flex;align-items:center;gap:8px;cursor:pointer}
.wa-book-btn:hover{background:#1eaa52;transform:translateY(-2px);box-shadow:0 8px 30px rgba(37,211,102,.4)}

/* CONTACT */
#contact{background:var(--dark-3)}
.ci{display:flex;align-items:flex-start;gap:20px;padding:22px;background:var(--dark-2);border:1px solid rgba(255,255,255,.06);border-radius:4px;transition:all .3s;margin-bottom:14px}
.ci:hover{border-color:rgba(255,107,0,.3);transform:translateX(4px)}
.ci-icon{width:46px;height:46px;background:var(--fire);border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0}
.soc-btn{width:50px;height:50px;background:var(--dark-2);border:1px solid rgba(255,255,255,.1);border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:rgba(255,255,255,.6);text-decoration:none;transition:all .3s cubic-bezier(.34,1.56,.64,1)}
.soc-btn:hover{background:var(--fire);border-color:transparent;color:#fff;transform:translateY(-4px) scale(1.1)}

/* AUDIO BARS */
.bars{display:flex;align-items:flex-end;gap:4px;height:46px}
.bar{width:4px;background:var(--fire);border-radius:2px 2px 0 0;animation:bd 1.2s ease-in-out infinite}
.bar:nth-child(1){height:20%;animation-delay:0s}
.bar:nth-child(2){height:60%;animation-delay:.15s}
.bar:nth-child(3){height:90%;animation-delay:.3s}
.bar:nth-child(4){height:45%;animation-delay:.45s}
.bar:nth-child(5){height:75%;animation-delay:.6s}
.bar:nth-child(6){height:30%;animation-delay:.75s}
.bar:nth-child(7){height:65%;animation-delay:.9s}
.bar:nth-child(8){height:50%;animation-delay:1.05s}
@keyframes bd{0%,100%{transform:scaleY(1)}50%{transform:scaleY(.2)}}

/* FOOTER */
footer{background:var(--dark);border-top:1px solid rgba(255,255,255,.06);padding:50px 0 28px}
.ft-logo{height:60px;margin-bottom:14px}

/* WHATSAPP FLOAT */
.wa-float{position:fixed;bottom:28px;right:28px;width:60px;height:60px;background:#25D366;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:#fff;text-decoration:none;z-index:9998;box-shadow:0 4px 20px rgba(37,211,102,.4);transition:all .3s cubic-bezier(.34,1.56,.64,1)}
.wa-float:hover{transform:scale(1.15);color:#fff;box-shadow:0 8px 30px rgba(37,211,102,.6)}
.wa-float::before{content:'';position:absolute;inset:-4px;border-radius:50%;border:2px solid rgba(37,211,102,.4);animation:wap 2s ease-out infinite}
@keyframes wap{0%{transform:scale(1);opacity:.6}100%{transform:scale(1.5);opacity:0}}

/* ALERTS */
.alert-fire{background:rgba(255,107,0,.1);border:1px solid var(--amber);color:var(--amber);border-radius:2px}
.alert-wa{background:rgba(37,211,102,.1);border:1px solid #25D366;color:#25D366;border-radius:2px}

@media(max-width:768px){section{padding:70px 0}.form-box{padding:22px}.ring{display:none}}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
  <div class="container">
    <a class="navbar-brand" href="#hero">
      <img src="images/logo.jpg" alt="DJ Yungbeat">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="nav">
      <ul class="navbar-nav gap-1">
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#mixtapes">Mixtapes</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="#booking">Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item">
          <a class="nav-link" href="shop.php" style="color:var(--amber)!important;">
            <i class="bi bi-bag-fill me-1"></i>Shop
          </a>
        </li>
        <li class="nav-item ms-2">
          <a class="btn-fire" href="#booking" style="padding:10px 22px;font-size:.82rem;">Book Now</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section id="hero">
  <div class="hero-grid"></div>
  <div class="glow g1"></div>
  <div class="glow g2"></div>
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6 order-2 order-lg-1">
        <p class="hero-sub mb-3" data-aos="fade-up" data-aos-delay="100">★ Nigeria's Premier DJ ★</p>
        <h1 class="hero-title mb-3" data-aos="fade-up" data-aos-delay="200">
          <span class="gt">The Plug</span><br>That Never<br>Misses.
        </h1>
        <p class="hero-desc mb-4" data-aos="fade-up" data-aos-delay="300">
          From Lagos to the world — DJ Yungbeat delivers heat you can't ignore. 
          Afrobeats, street anthems, and every frequency in between.
        </p>
        <div class="d-flex gap-3 flex-wrap mb-5" data-aos="fade-up" data-aos-delay="400">
          <a href="#mixtapes" class="btn-fire">Stream Mixtapes</a>
          <a href="#booking" class="btn-of">Book A Show</a>
        </div>
        <div class="d-flex gap-4 flex-wrap" data-aos="fade-up" data-aos-delay="500">
          <div><div class="stat-num" data-count="300">0</div><div class="stat-lbl">Shows Done</div></div>
          <div><div class="stat-num" data-count="50">0</div><div class="stat-lbl">Mixtapes</div></div>
          <div><div class="stat-num" data-count="8">0</div><div class="stat-lbl">Years Active</div></div>
          <div><div class="stat-num" data-count="12">0</div><div class="stat-lbl">Countries</div></div>
        </div>
        <div class="bars mt-4" data-aos="fade-up" data-aos-delay="600">
          <div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div>
          <div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div>
        </div>
      </div>
      <div class="col-lg-6 order-1 order-lg-2 text-center" data-aos="fade-left" data-aos-delay="200">
        <div style="position:relative;display:inline-block;">
          <div class="ring"></div><div class="ring"></div><div class="ring"></div>
          <img src="images/logo.jpg" alt="DJ Yungbeat" class="hero-logo">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TICKER -->
<div class="ticker-wrap">
  <div class="ticker-content">
    <?php for($i=0;$i<2;$i++): ?>
    <span class="tick-item">DJ Yungbeat</span><span class="tick-dot tick-item">✦</span>
    <span class="tick-item">The Plug Boi</span><span class="tick-dot tick-item">✦</span>
    <span class="tick-item">Afrobeats</span><span class="tick-dot tick-item">✦</span>
    <span class="tick-item">Street Anthems</span><span class="tick-dot tick-item">✦</span>
    <span class="tick-item">Lagos To The World</span><span class="tick-dot tick-item">✦</span>
    <span class="tick-item">Book Now</span><span class="tick-dot tick-item">✦</span>
    <span class="tick-item">Amapiano</span><span class="tick-dot tick-item">✦</span>
    <span class="tick-item">Night Frequency</span><span class="tick-dot tick-item">✦</span>
    <span class="tick-item">Plugboi Wears</span><span class="tick-dot tick-item">✦</span>
    <span class="tick-item">Shop Now</span><span class="tick-dot tick-item">✦</span>
    <?php endfor; ?>
  </div>
</div>

<!-- ABOUT -->
<section id="about">
  <div class="container">
    <!-- BIO ROW -->
    <div class="row align-items-center gy-5 mb-5">
      <div class="col-lg-5" data-aos="fade-right">
        <div class="about-frame">
          <img src="images/logo.jpg" alt="DJ Yungbeat" class="img-fluid">
          <div class="about-border"></div>
        </div>
      </div>
      <div class="col-lg-7 ps-lg-5" data-aos="fade-left">
        <p class="sec-lbl">The Story</p>
        <h2 class="sec-title mb-3">Who Is <span class="gt">Yungbeat?</span></h2>
        <div class="fire-div"></div>
        <p class="mb-3" style="color:rgba(255,255,255,.72);line-height:1.85;font-size:1.02rem;">
          Born and raised in the heart of Lagos, Nigeria, <strong style="color:#fff;">DJ Yungbeat</strong> — widely 
          celebrated as <em style="color:var(--amber);">"The Plug Boi"</em> — is one of Africa's most electrifying 
          DJ talents. His journey began in the back streets of Surulere, where he first discovered his 
          gift for reading a crowd and turning any room into a dance floor.
        </p>
        <p class="mb-3" style="color:rgba(255,255,255,.72);line-height:1.85;font-size:1.02rem;">
          With over <strong style="color:#fff;">8 years behind the decks</strong>, Yungbeat has evolved from a 
          neighbourhood DJ into a nationally recognized selector — the go-to plug for top brands, premier 
          clubs, A-list artists, and international festivals. His genre-defying sets blend Afrobeats, 
          Amapiano, Street-pop, Dancehall, and global influences into a seamless, high-energy experience.
        </p>
        <p class="mb-4" style="color:rgba(255,255,255,.72);line-height:1.85;font-size:1.02rem;">
          He doesn't just play music — <strong style="color:#fff;">he controls the room</strong>. Whether it's 
          500 or 50,000 people, Yungbeat delivers a performance that people talk about long after 
          the night ends. Fluent in music the way others are fluent in language — Lagos gave him the 
          sound, and the world is his stage.
        </p>
        <div class="mb-4">
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-1"><span class="skill-lbl">Afrobeats & Amapiano</span><span style="font-size:.75rem;color:var(--amber);">98%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="98"></div></div>
          </div>
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-1"><span class="skill-lbl">Crowd Energy & Reading</span><span style="font-size:.75rem;color:var(--amber);">96%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="96"></div></div>
          </div>
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-1"><span class="skill-lbl">Mixing & Production</span><span style="font-size:.75rem;color:var(--amber);">91%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="91"></div></div>
          </div>
          <div>
            <div class="d-flex justify-content-between mb-1"><span class="skill-lbl">International Bookings</span><span style="font-size:.75rem;color:var(--amber);">85%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="85"></div></div>
          </div>
        </div>
        <a href="#booking" class="btn-fire">Book Yungbeat</a>
      </div>
    </div>

    <!-- TIMELINE + AWARDS -->
    <div class="row gy-5 mt-3">
      <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
        <p class="sec-lbl">Career Timeline</p>
        <h3 class="df mb-4" style="font-size:2rem;">The <span class="gt">Journey</span></h3>
        <div class="timeline">
          <div class="tl-item">
            <div class="tl-year">2016</div>
            <div class="tl-title">The Beginning — Surulere, Lagos</div>
            <div class="tl-desc">Started playing at local house parties and small clubs. Word spread fast — this kid had something special.</div>
          </div>
          <div class="tl-item">
            <div class="tl-year">2018</div>
            <div class="tl-title">First Residency — Club Elevate</div>
            <div class="tl-desc">Landed his first club residency and released debut mixtape "The First Plug," which racked up 50k downloads in 3 weeks.</div>
          </div>
          <div class="tl-item">
            <div class="tl-year">2020</div>
            <div class="tl-title">Brand Collaborations Begin</div>
            <div class="tl-desc">First major brand deal with MTN Nigeria. Became the official DJ for multiple Hennessy events across Lagos.</div>
          </div>
          <div class="tl-item">
            <div class="tl-year">2022</div>
            <div class="tl-title">International Expansion</div>
            <div class="tl-desc">First international gig in London. "Lagos 2 London" mixtape broke streaming records on Audiomack. Dubai followed soon after.</div>
          </div>
          <div class="tl-item">
            <div class="tl-year">2023</div>
            <div class="tl-title">The Plug Boi Era — Peak Recognition</div>
            <div class="tl-desc">Burna Boy support tour. Beat FM radio slot. CAF Awards. Over 100 events in a single year. Nigeria's most booked DJ.</div>
          </div>
          <div class="tl-item" style="margin-bottom:0">
            <div class="tl-year">2024</div>
            <div class="tl-title">Festival Headliner & Global Reach</div>
            <div class="tl-desc">Headlined Lagos Vibes Festival. New mixtape "Street Anthems Vol. 3" drops. Eyes set firmly on the global stage.</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
        <p class="sec-lbl">Recognition</p>
        <h3 class="df mb-4" style="font-size:2rem;">Awards & <span class="gt">Achievements</span></h3>
        <div class="row g-3">
          <?php
          $awards = [
            ["icon"=>"bi-trophy-fill","title"=>"Best DJ Lagos","body"=>"City Plug Awards 2023","color"=>"#F5A800"],
            ["icon"=>"bi-star-fill","title"=>"DJ of the Year","body"=>"Nigeria Entertainment Awards 2022","color"=>"#FF6B00"],
            ["icon"=>"bi-music-note-beamed","title"=>"50+ Mixtapes","body"=>"Over 2M combined streams","color"=>"#C0001A"],
            ["icon"=>"bi-globe","title"=>"12 Countries","body"=>"International performances worldwide","color"=>"#F5A800"],
            ["icon"=>"bi-people-fill","title"=>"300+ Shows","body"=>"Clubs, festivals, private events","color"=>"#FF6B00"],
            ["icon"=>"bi-broadcast","title"=>"Beat FM Feature","body"=>"Monthly mix slot — 2M+ listeners","color"=>"#C0001A"],
          ];
          foreach($awards as $a): ?>
          <div class="col-6">
            <div style="background:var(--dark-3);border:1px solid rgba(255,255,255,.07);border-radius:4px;padding:20px;transition:all .3s;" class="h-100"
                 onmouseover="this.style.borderColor='rgba(255,107,0,.3)';this.style.transform='translateY(-3px)'"
                 onmouseout="this.style.borderColor='rgba(255,255,255,.07)';this.style.transform='translateY(0)'">
              <div style="font-size:1.6rem;color:<?=$a['color']?>;margin-bottom:10px;"><i class="bi <?=$a['icon']?>"></i></div>
              <div style="font-family:'Bebas Neue',sans-serif;font-size:1.1rem;letter-spacing:1px;margin-bottom:4px;"><?=$a['title']?></div>
              <div style="font-size:.78rem;color:var(--muted);line-height:1.5;"><?=$a['body']?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MIXTAPES -->
<section id="mixtapes">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="sec-lbl justify-content-center">Discography</p>
      <h2 class="sec-title">Latest <span class="gt">Mixtapes</span></h2>
      <p class="mt-3" style="color:var(--muted);max-width:480px;margin:auto;">Stream, download and share — available on Spotify, Audiomack and Boomplay.</p>
    </div>
    <div class="row g-4">
      <?php foreach($mixtapes as $i=>$mt): ?>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?=($i%4)*80?>">
        <div class="mix-card">
          <div class="mix-img">
            <img src="<?=$mt['cover']?>" alt="<?=$mt['title']?>">
            <div class="mix-overlay"></div>
            <span class="mix-yr"><?=$mt['year']?></span>
            <div class="play-btn"><i class="bi bi-play-fill"></i></div>
          </div>
          <div class="mix-body">
            <div class="mix-title"><?=$mt['title']?></div>
            <p class="mix-desc"><?=$mt['description']?></p>
            <div class="stream-links">
              <a href="<?=$mt['spotify']?>" target="_blank" class="s-btn sp"><i class="bi bi-spotify"></i> Spotify</a>
              <a href="<?=$mt['audiomack']?>" target="_blank" class="s-btn"><i class="bi bi-music-note"></i> Audiomack</a>
              <a href="<?=$mt['boomplay']?>" target="_blank" class="s-btn bm"><i class="bi bi-headphones"></i> Boomplay</a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5" data-aos="fade-up">
      <a href="https://audiomack.com/" target="_blank" class="btn-of">
        <i class="bi bi-music-note-list me-2"></i>View All Releases
      </a>
    </div>
  </div>
</section>

<!-- GALLERY -->
<section id="gallery">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="sec-lbl justify-content-center">Moments</p>
      <h2 class="sec-title">The <span class="gt">Gallery</span></h2>
      <p class="mt-3" style="color:var(--muted);max-width:440px;margin:auto;">Every picture tells a story — from Lagos nights to international stages.</p>
    </div>
    <div class="gal-grid" id="galGrid">
      <?php foreach($gallery as $i=>$img): ?>
      <div class="gal-item" data-aos="fade-up" data-aos-delay="<?=($i%3)*80?>"
           onclick="openLightbox('<?=$img['src']?>','<?=htmlspecialchars($img['caption'])?>')">
        <img src="<?=$img['src']?>" alt="<?=$img['caption']?>" loading="lazy">
        <div class="gal-overlay">
          <span class="gal-caption"><i class="bi bi-zoom-in me-1"></i><?=$img['caption']?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
  <div class="lb-inner">
    <button class="lb-close" onclick="document.getElementById('lightbox').classList.remove('open')">
      <i class="bi bi-x-lg"></i>
    </button>
    <img id="lbImg" src="" alt="">
    <div class="lb-cap" id="lbCap"></div>
  </div>
</div>

<!-- PROJECTS -->
<section id="projects">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="sec-lbl justify-content-center">Portfolio</p>
      <h2 class="sec-title">Notable <span class="gt">Projects</span></h2>
      <p class="mt-3" style="color:var(--muted);max-width:480px;margin:auto;">From brand activations to festival headliners — Yungbeat's resume speaks volumes.</p>
    </div>
    <div class="row g-4">
      <?php foreach($projects as $i=>$p): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?=($i%3)*90?>">
        <div class="proj-card">
          <div style="overflow:hidden;">
            <img src="<?=$p['image']?>" class="proj-img" alt="<?=$p['title']?>">
          </div>
          <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
              <span class="proj-badge"><?=$p['type']?></span>
              <span class="proj-date"><?=$p['date']?></span>
            </div>
            <div class="proj-title mb-2"><?=$p['title']?></div>
            <p style="font-size:.84rem;color:var(--muted);line-height:1.65;margin:0;"><?=$p['desc']?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- BOOKING -->
<section id="booking">
  <div class="container" style="position:relative;z-index:1;">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="sec-lbl justify-content-center">Availability</p>
      <h2 class="sec-title">Book <span class="gt">The Plug</span></h2>
      <p class="mt-3" style="color:var(--muted);max-width:500px;margin:auto;">
        Your booking request is sent directly to Yungbeat's email <strong style="color:var(--amber);">AND</strong> as a WhatsApp message for the fastest response.
      </p>
    </div>
    <div class="row gy-5">
      <div class="col-lg-4" data-aos="fade-right">
        <p class="sec-lbl">Event Types</p>
        <div class="d-grid gap-2 mb-4">
          <?php $types=['🎉 Club / Night Events','🎤 Concerts & Festivals','💼 Corporate Events','💍 Weddings & Private','🎓 Campus Events','📻 Radio / Podcast']; ?>
          <?php foreach($types as $t): ?>
          <div class="book-type"><?=$t?></div>
          <?php endforeach; ?>
        </div>
        <div class="ci" style="margin:0;">
          <div class="ci-icon"><i class="bi bi-whatsapp"></i></div>
          <div>
            <div style="font-size:.72rem;letter-spacing:2px;color:var(--amber);text-transform:uppercase;font-family:'Barlow Condensed',sans-serif;font-weight:700;">Direct WhatsApp</div>
            <a href="https://wa.me/<?=$whatsapp_number?>" target="_blank" style="color:#fff;text-decoration:none;font-size:.88rem;">Message The Plug Boi Directly →</a>
          </div>
        </div>
        <div class="ci mt-2">
          <div class="ci-icon"><i class="bi bi-envelope-fill"></i></div>
          <div>
            <div style="font-size:.72rem;letter-spacing:2px;color:var(--amber);text-transform:uppercase;font-family:'Barlow Condensed',sans-serif;font-weight:700;">Email Bookings</div>
            <span style="color:#fff;font-size:.88rem;"><?=$booking_email?></span>
          </div>
        </div>
      </div>
      <div class="col-lg-8" data-aos="fade-left">
        <div class="form-box">
          <?php if($booking_status === "success"): ?>
          <div class="alert alert-fire mb-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Booking request sent!</strong> An email has been sent to our team.
          </div>
          <div class="alert alert-wa mb-4">
            <i class="bi bi-whatsapp me-2"></i>
            <strong>One more step:</strong> 
            <a href="<?=$wa_redirect?>" target="_blank" style="color:#25D366;font-weight:700;">
              Click here to also send via WhatsApp →
            </a>
          </div>
          <?php endif; ?>

          <form method="POST" action="#booking" id="bookingForm">
            <input type="hidden" name="booking_form" value="1">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name *</label>
                <input type="text" class="form-control" name="name" placeholder="John Doe" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone / WhatsApp *</label>
                <input type="text" class="form-control" name="phone" placeholder="+234 000 000 0000" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" placeholder="you@email.com">
              </div>
              <div class="col-md-6">
                <label class="form-label">Event Type *</label>
                <select class="form-select" name="event_type" required>
                  <option value="">Select event type...</option>
                  <option>Club / Night Event</option>
                  <option>Concert / Festival</option>
                  <option>Corporate Event</option>
                  <option>Wedding / Private Party</option>
                  <option>Campus Event</option>
                  <option>Radio / Podcast</option>
                  <option>Brand Activation</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Event Date</label>
                <input type="date" class="form-control" name="event_date">
              </div>
              <div class="col-md-6">
                <label class="form-label">Location / City *</label>
                <input type="text" class="form-control" name="location" placeholder="Lagos, Nigeria" required>
              </div>
              <div class="col-12">
                <label class="form-label">Event Details</label>
                <textarea class="form-control" name="message" rows="4" placeholder="Expected crowd size, duration, special requirements, budget range..."></textarea>
              </div>
              <div class="col-12">
                <div class="d-flex gap-3 flex-wrap">
                  <button type="submit" class="btn-fire" style="font-size:.95rem;padding:15px 32px;flex:1;min-width:200px;">
                    <i class="bi bi-send-fill me-2"></i>Send Booking Request
                  </button>
                  <button type="button" class="wa-book-btn" id="waDirectBtn" style="flex:1;min-width:180px;padding:15px 24px;">
                    <i class="bi bi-whatsapp"></i>Send via WhatsApp
                  </button>
                </div>
                <p style="font-size:.75rem;color:var(--muted);margin-top:10px;"><i class="bi bi-info-circle me-1"></i>Submitting the form sends an email + shows a WhatsApp link. The WhatsApp button sends directly.</p>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="sec-lbl justify-content-center">Get In Touch</p>
      <h2 class="sec-title">Connect With <span class="gt">The Plug</span></h2>
    </div>
    <div class="row gy-4">
      <div class="col-lg-4" data-aos="fade-right">
        <div class="ci">
          <div class="ci-icon"><i class="bi bi-envelope-fill"></i></div>
          <div>
            <div style="font-size:.72rem;letter-spacing:2px;color:var(--amber);font-family:'Barlow Condensed',sans-serif;font-weight:700;text-transform:uppercase;">Email</div>
            <div style="font-size:.9rem;margin-top:4px;"><?=$booking_email?></div>
          </div>
        </div>
        <div class="ci">
          <div class="ci-icon"><i class="bi bi-telephone-fill"></i></div>
          <div>
            <div style="font-size:.72rem;letter-spacing:2px;color:var(--amber);font-family:'Barlow Condensed',sans-serif;font-weight:700;text-transform:uppercase;">Phone / WhatsApp</div>
            <div style="font-size:.9rem;margin-top:4px;">+234 800 000 0000</div>
          </div>
        </div>
        <div class="ci">
          <div class="ci-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <div>
            <div style="font-size:.72rem;letter-spacing:2px;color:var(--amber);font-family:'Barlow Condensed',sans-serif;font-weight:700;text-transform:uppercase;">Base</div>
            <div style="font-size:.9rem;margin-top:4px;">Lagos, Nigeria 🇳🇬</div>
          </div>
        </div>
        <p class="sec-lbl mt-4">Follow The Plug</p>
        <div class="d-flex gap-2 flex-wrap">
          <a href="#" class="soc-btn" title="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="soc-btn" title="TikTok"><i class="bi bi-tiktok"></i></a>
          <a href="#" class="soc-btn" title="YouTube"><i class="bi bi-youtube"></i></a>
          <a href="#" class="soc-btn" title="Twitter/X"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="soc-btn" title="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="soc-btn" title="Audiomack"><i class="bi bi-music-note-beamed"></i></a>
          <a href="https://wa.me/<?=$whatsapp_number?>" target="_blank" class="soc-btn" style="background:#25D366;border-color:#25D366;color:#fff;" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>
      <div class="col-lg-8" data-aos="fade-left">
        <div class="form-box">
          <?php if($contact_status==="success"): ?>
          <div class="alert alert-fire mb-4"><i class="bi bi-check-circle-fill me-2"></i>Message sent! We'll get back to you shortly.</div>
          <?php endif; ?>
          <h3 class="df mb-4" style="font-size:1.8rem;">Send a Message</h3>
          <form method="POST">
            <input type="hidden" name="contact_form" value="1">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" placeholder="Your Name">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="your@email.com">
              </div>
              <div class="col-12">
                <label class="form-label">Subject</label>
                <input type="text" class="form-control" placeholder="Collaboration, Feature, Press, Media...">
              </div>
              <div class="col-12">
                <label class="form-label">Message</label>
                <textarea class="form-control" rows="5" placeholder="Your message here..."></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-fire"><i class="bi bi-send me-2"></i>Send Message</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PLUGBOI WEARS PROMO -->
<section style="padding:80px 0;background:var(--dark);position:relative;overflow:hidden;">
  <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 30% 50%,rgba(192,0,26,.18),transparent 55%),radial-gradient(ellipse at 75% 30%,rgba(245,168,0,.1),transparent 50%);pointer-events:none;"></div>
  <div class="container" style="position:relative;z-index:1;">
    <div class="row align-items-center gy-4">
      <div class="col-lg-7" data-aos="fade-right">
        <p class="sec-lbl">New Drop</p>
        <h2 class="sec-title mb-3">Plugboi <span class="gt">Wears</span></h2>
        <div class="fire-div"></div>
        <p style="color:rgba(255,255,255,.7);font-size:1.05rem;line-height:1.8;max-width:520px;margin-bottom:28px;">
          The Plug Boi has his own lane in fashion too. <strong style="color:#fff;">Plugboi Wears</strong> is street culture 
          meets Lagos heat — bold graphics, premium quality, and that signature energy in every stitch. 
          Wear the plug.
        </p>
        <div class="d-flex gap-3 flex-wrap align-items-center">
          <a href="shop.php" class="btn-fire" style="font-size:1rem;padding:15px 40px;">
            <i class="bi bi-bag-fill me-2"></i>Shop the Collection
          </a>
          <span style="font-size:.82rem;color:var(--muted);letter-spacing:1px;">Free delivery on orders over ₦15,000</span>
        </div>
      </div>
      <div class="col-lg-5" data-aos="fade-left">
        <div class="row g-3">
          <?php
          $promo_items = [
            ["img"=>"https://images.unsplash.com/photo-1620799140188-3b2a02fd9a77?w=300&q=80","name"=>"Plug Boi Tee","price"=>"₦8,500"],
            ["img"=>"https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=300&q=80","name"=>"Yungbeat Hoodie","price"=>"₦18,000"],
            ["img"=>"https://images.unsplash.com/photo-1588117305388-c2631a279f82?w=300&q=80","name"=>"Street Cap","price"=>"₦5,500"],
          ];
          foreach($promo_items as $pi): ?>
          <div class="col-4">
            <a href="shop.php" style="text-decoration:none;display:block;background:var(--dark-3);border:1px solid rgba(255,255,255,.07);border-radius:4px;overflow:hidden;transition:all .3s;"
               onmouseover="this.style.borderColor='rgba(255,107,0,.4)';this.style.transform='translateY(-4px)'"
               onmouseout="this.style.borderColor='rgba(255,255,255,.07)';this.style.transform='translateY(0)'">
              <img src="<?=$pi['img']?>" alt="<?=$pi['name']?>" style="width:100%;height:110px;object-fit:cover;filter:brightness(.85);">
              <div style="padding:10px;">
                <div style="font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.8rem;letter-spacing:1px;color:#fff;margin-bottom:2px;"><?=$pi['name']?></div>
                <div style="font-size:.78rem;background:var(--fire);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;font-weight:700;"><?=$pi['price']?></div>
              </div>
            </a>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="row gy-4 align-items-center">
      <div class="col-lg-4 text-center text-lg-start">
        <img src="images/logo.jpg" class="ft-logo" alt="DJ Yungbeat">
        <p style="font-size:.85rem;color:var(--muted);max-width:270px;line-height:1.7;">Nigeria's Plug Boi — delivering heat from Lagos to the world, one set at a time.</p>
      </div>
      <div class="col-lg-4 text-center">
        <div class="bars justify-content-center">
          <div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div>
          <div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div>
        </div>
        <p class="mt-3 df" style="font-size:1.1rem;letter-spacing:3px;color:var(--amber);">ALWAYS ON. ALWAYS FIRE.</p>
        <div class="d-flex gap-2 justify-content-center mt-3">
          <a href="#about" style="font-size:.78rem;color:var(--muted);text-decoration:none;">About</a>
          <span style="color:var(--muted);">·</span>
          <a href="#mixtapes" style="font-size:.78rem;color:var(--muted);text-decoration:none;">Mixtapes</a>
          <span style="color:var(--muted);">·</span>
          <a href="#gallery" style="font-size:.78rem;color:var(--muted);text-decoration:none;">Gallery</a>
          <span style="color:var(--muted);">·</span>
          <a href="#booking" style="font-size:.78rem;color:var(--muted);text-decoration:none;">Booking</a>
        </div>
      </div>
      <div class="col-lg-4 text-center text-lg-end">
        <div class="d-flex gap-2 justify-content-center justify-content-lg-end flex-wrap">
          <a href="#" class="soc-btn"><i class="bi bi-instagram"></i></a>
          <a href="#" class="soc-btn"><i class="bi bi-tiktok"></i></a>
          <a href="#" class="soc-btn"><i class="bi bi-youtube"></i></a>
          <a href="#" class="soc-btn"><i class="bi bi-twitter-x"></i></a>
        </div>
      </div>
    </div>
    <hr style="border-color:rgba(255,255,255,.06);margin:30px 0;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <p style="font-size:.78rem;color:var(--muted);margin:0;">&copy; <?=date('Y')?> DJ Yungbeat The Plug Boi. All Rights Reserved.</p>
      <a href="#booking" style="font-size:.78rem;color:var(--amber);text-decoration:none;">Book Now ↑</a>
    </div>
  </div>
</footer>

<!-- WHATSAPP FLOAT -->
<a href="https://wa.me/<?=$whatsapp_number?>?text=Hi%20DJ%20Yungbeat%2C%20I%20want%20to%20make%20a%20booking!"
   target="_blank" class="wa-float" title="Chat on WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({duration:700,easing:'ease-out-cubic',once:true,offset:60});

// Navbar scroll
const nav=document.getElementById('navbar');
window.addEventListener('scroll',()=>nav.classList.toggle('scrolled',scrollY>60));

// Active nav on scroll
const secs=document.querySelectorAll('section[id]');
const nls=document.querySelectorAll('.nav-link[href^="#"]');
new IntersectionObserver(e=>{e.forEach(en=>{if(en.isIntersecting){nls.forEach(l=>l.classList.remove('active'));const a=document.querySelector(`.nav-link[href="#${en.target.id}"]`);if(a)a.classList.add('active')}})},{threshold:.35}).observe.call({observe:s=>secs.forEach(s2=>s.observe(s2))},null)||secs.forEach(s=>new IntersectionObserver(e=>{if(e[0].isIntersecting){nls.forEach(l=>l.classList.remove('active'));const a=document.querySelector(`.nav-link[href="#${s.id}"]`);if(a)a.classList.add('active')}},{threshold:.35}).observe(s));

// Counter animation
function animCounters(){document.querySelectorAll('[data-count]').forEach(el=>{const t=+el.dataset.count,step=t/60;let c=0;const id=setInterval(()=>{c=Math.min(c+step,t);el.textContent=Math.floor(c)+'+';if(c>=t)clearInterval(id)},20)})}

// Skill bars
function animSkills(){document.querySelectorAll('.skill-fill').forEach(b=>b.style.width=b.dataset.width+'%')}

new IntersectionObserver(e=>{if(e[0].isIntersecting)animCounters()},{threshold:.3}).observe(document.getElementById('hero'));
new IntersectionObserver(e=>{if(e[0].isIntersecting)animSkills()},{threshold:.2}).observe(document.getElementById('about'));

// Booking type buttons
document.querySelectorAll('.book-type').forEach(b=>{
  b.addEventListener('click',function(){
    document.querySelectorAll('.book-type').forEach(x=>x.classList.remove('active'));
    this.classList.add('active');
    const m={'🎉 Club / Night Events':'Club / Night Event','🎤 Concerts & Festivals':'Concert / Festival','💼 Corporate Events':'Corporate Event','💍 Weddings & Private':'Wedding / Private Party','🎓 Campus Events':'Campus Event','📻 Radio / Podcast':'Radio / Podcast'};
    const sel=document.querySelector('select[name="event_type"]');
    if(sel&&m[this.textContent.trim()])sel.value=m[this.textContent.trim()];
    document.getElementById('booking').scrollIntoView({behavior:'smooth'});
  });
});

// WhatsApp direct button
document.getElementById('waDirectBtn').addEventListener('click',function(){
  const f=document.getElementById('bookingForm');
  const name=f.querySelector('[name=name]').value||'Not provided';
  const phone=f.querySelector('[name=phone]').value||'Not provided';
  const email=f.querySelector('[name=email]').value||'Not provided';
  const event=f.querySelector('[name=event_type]').value||'Not specified';
  const date=f.querySelector('[name=event_date]').value||'Not specified';
  const loc=f.querySelector('[name=location]').value||'Not specified';
  const msg=f.querySelector('[name=message]').value||'';
  const text=encodeURIComponent(
    `🎧 *BOOKING REQUEST*\n\n`+
    `👤 *Name:* ${name}\n`+
    `📞 *Phone:* ${phone}\n`+
    `📧 *Email:* ${email}\n`+
    `🎉 *Event:* ${event}\n`+
    `📅 *Date:* ${date}\n`+
    `📍 *Location:* ${loc}\n`+
    (msg?`💬 *Details:* ${msg}`:'')
  );
  window.open(`https://wa.me/<?=$whatsapp_number?>?text=${text}`,'_blank');
});

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',e=>{
    const t=document.querySelector(a.getAttribute('href'));
    if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth'});
    const m=document.getElementById('nav');
    if(m.classList.contains('show'))new bootstrap.Collapse(m).hide()}
  });
});

// Lightbox
function openLightbox(src,cap){
  document.getElementById('lbImg').src=src;
  document.getElementById('lbCap').textContent=cap;
  document.getElementById('lightbox').classList.add('open');
  document.body.style.overflow='hidden';
}
function closeLightbox(e){
  if(e.target===document.getElementById('lightbox')||e.target.closest('.lb-close')){
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow='';
  }
}
document.addEventListener('keydown',e=>{if(e.key==='Escape'){document.getElementById('lightbox').classList.remove('open');document.body.style.overflow=''}});
</script>
</body>
</html>
<?php
// Shared CSS — StayCloud Theme
?>
<style>
    :root {
      /* ── Brand core (from logo) ── */
      --sky: #0092D1;
      --sky-dark: #0079B8;
      --sky-deep: #005A8A;
      --sky-light: #E0F4FD;
      --sky-mid: #BAE8FA;
      --orange: #F0A014;
      --orange-dark: #D4880A;
      --orange-light: #FFF0D0;

      /* ── Light surface palette ── */
      --navy: #F4F8FF;
      /* page background: icy white-blue */
      --navy-mid: #FFFFFF;
      /* card background: pure white */
      --navy-light: #EAF4FB;
      /* subtle surface: sky-tinted */

      /* ── Text ── */
      --white: #0F2133;
      /* primary text: deep navy (replaces white) */
      --slate-light: #3A5570;
      /* secondary text */
      --slate: #7A98B2;
      /* muted text */

      /* ── Functional ── */
      --green: #059669;
      --red: #DC2626;

      /* ── Borders ── */
      --border: rgba(0, 146, 209, 0.25);
      --border-sub: rgba(0, 146, 209, 0.12);
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Lexend', sans-serif;
      background: var(--navy);
      color: var(--white);
      overflow-x: hidden;
      font-size: 16px;
      line-height: 1.65;
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events: none;
      z-index: 0;
      opacity: 0.08;
    }

    h1,
    h2,
    h3 {
      font-family: 'Fraunces', serif;
      font-weight: 600;
      line-height: 1.15;
    }

    .sky {
      color: var(--sky);
    }

    .orange {
      color: var(--orange);
    }

    .slate-c {
      color: var(--slate);
    }

    nav {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 100;
      padding: 0.9rem max(1.5rem, calc((100vw - 1200px) / 2 + 1.5rem));
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid var(--border-sub);
      box-shadow: 0 1px 12px rgba(0, 146, 209, 0.1);
      transition: background 0.3s;
    }

    .nav-logo {
      text-decoration: none;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 0;
      list-style: none;
    }

    .nav-item {
      position: relative;
    }

    .nav-item>a {
      color: var(--slate);
      text-decoration: none;
      font-size: 0.875rem;
      font-weight: 500;
      padding: 0.5rem 1rem;
      display: flex;
      align-items: center;
      gap: 0.3rem;
      transition: color 0.2s;
      white-space: nowrap;
    }

    .nav-item>a:hover {
      color: var(--sky);
    }

    .nav-item>a svg {
      transition: transform 0.2s;
    }

    .nav-item:hover>a svg {
      transform: rotate(180deg);
    }

    .dropdown {
      position: absolute;
      top: calc(100% + 4px);
      left: 0;
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      box-shadow: 0 8px 32px rgba(0, 146, 209, 0.15);
      border-radius: 10px;
      padding: 0.5rem;
      min-width: 230px;
      opacity: 0;
      visibility: hidden;
      transform: translateY(-6px);
      transition: all 0.2s;
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);
      z-index: 200;
    }

    .nav-item:hover .dropdown {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .dropdown a {
      display: block;
      padding: 0.5rem 0.75rem;
      border-radius: 6px;
      color: var(--white);
      text-decoration: none;
      font-size: 0.83rem;
      transition: all 0.15s;
    }

    .dropdown a:hover {
      background: rgba(14, 165, 233, 0.1);
      color: var(--sky);
    }

    .nav-cta {
      background: linear-gradient(135deg, var(--sky), var(--sky-dark));
      color: white;
      padding: 0.6rem 1.4rem;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.875rem;
      cursor: pointer;
      border: none;
      text-decoration: none;
      transition: all 0.2s;
      box-shadow: 0 4px 14px rgba(14, 165, 233, 0.35);
    }

    .nav-cta:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(14, 165, 233, 0.45);
    }

    .hero {
      min-height: 100vh;
      padding: 7rem 2rem 4rem;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
      background: linear-gradient(160deg, #E8F6FD 0%, #F4F8FF 50%, #FFFFFF 100%);
    }

    .hero-grid-bg {
      position: absolute;
      inset: 0;
      background-image: linear-gradient(rgba(0, 146, 209, 0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 146, 209, 0.08) 1px, transparent 1px);
      background-size: 52px 52px;
      mask-image: radial-gradient(ellipse 80% 70% at 50% 50%, black 20%, transparent 100%);
    }

    .hero-glow {
      position: absolute;
      width: 700px;
      height: 500px;
      background: radial-gradient(ellipse, rgba(0, 146, 209, 0.15) 0%, transparent 70%);
      top: 40%;
      left: 50%;
      transform: translate(-50%, -60%);
      pointer-events: none;
    }

    .hero-content {
      max-width: 1200px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: center;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: rgba(0, 146, 209, 0.08);
      border: 1px solid var(--border);
      padding: 0.35rem 0.9rem;
      border-radius: 999px;
      font-size: 0.78rem;
      color: var(--sky-dark);
      margin-bottom: 1.4rem;
      animation: fadeUp 0.5s ease both;
    }

    .badge-pulse {
      width: 6px;
      height: 6px;
      background: var(--green);
      border-radius: 50%;
      animation: pulse 2s infinite;
    }

    .hero-title {
      font-size: clamp(2.2rem, 4.5vw, 3.6rem);
      margin-bottom: 1.2rem;
      animation: fadeUp 0.5s 0.08s ease both;
      opacity: 0;
    }

    .hero-sub {
      color: var(--slate);
      font-size: 1rem;
      margin-bottom: 1rem;
      max-width: 500px;
      animation: fadeUp 0.5s 0.16s ease both;
      opacity: 0;
    }

    .hero-tagline {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin-bottom: 2rem;
      animation: fadeUp 0.5s 0.22s ease both;
      opacity: 0;
    }

    .tagline-item {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.82rem;
      color: var(--slate);
    }

    .tagline-item svg {
      color: var(--sky);
    }

    .hero-ctas {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      animation: fadeUp 0.5s 0.28s ease both;
      opacity: 0;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--sky), var(--sky-dark));
      color: white;
      padding: 0.85rem 2rem;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      border: none;
      text-decoration: none;
      transition: all 0.25s;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      box-shadow: 0 6px 20px rgba(14, 165, 233, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(14, 165, 233, 0.4);
    }

    .btn-ghost {
      background: transparent;
      color: var(--white);
      padding: 0.85rem 2rem;
      border-radius: 8px;
      font-weight: 500;
      font-size: 0.95rem;
      cursor: pointer;
      border: 1px solid var(--border);
      text-decoration: none;
      transition: all 0.25s;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-ghost:hover {
      border-color: var(--sky-dark);
      color: var(--sky-dark);
      background: var(--sky-light);
    }

    .hero-stats {
      display: flex;
      gap: 2.5rem;
      margin-top: 2.5rem;
      animation: fadeUp 0.5s 0.36s ease both;
      opacity: 0;
    }

    .stat-item {
      border-left: 2px solid var(--sky);
      padding-left: 1rem;
    }

    .stat-num {
      font-family: 'Fraunces', serif;
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--orange-dark);
    }

    .stat-label {
      font-size: 0.78rem;
      color: var(--slate);
      font-weight: 500;
    }

    .hero-visual {
      position: relative;
      animation: fadeIn 0.8s 0.3s ease both;
      opacity: 0;
    }

    .dash-card {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 16px 60px rgba(0, 92, 160, 0.15);
      transform: perspective(1000px) rotateY(-4deg) rotateX(2deg);
      transition: transform 0.4s;
    }

    .dash-card:hover {
      transform: perspective(1000px) rotateY(0deg) rotateX(0deg);
    }

    .dash-bar {
      background: var(--sky-light);
      padding: 0.7rem 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      border-bottom: 1px solid var(--border-sub);
    }

    .dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
    }

    .dash-bar-title {
      font-size: 0.75rem;
      color: var(--sky-dark);
      margin: 0 auto;
      font-weight: 600;
    }

    .dash-body {
      padding: 1.1rem;
    }

    .metrics-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.65rem;
      margin-bottom: 1rem;
    }

    .metric {
      background: var(--sky-light);
      border-radius: 8px;
      padding: 0.75rem;
      border: 1px solid var(--border);
    }

    .metric-l {
      font-size: 0.68rem;
      color: var(--sky-deep);
      margin-bottom: 0.2rem;
      font-weight: 600;
      letter-spacing: 0.04em;
    }

    .metric-v {
      font-family: 'Fraunces', serif;
      font-size: 1.3rem;
      font-weight: 700;
    }

    .metric-c {
      font-size: 0.68rem;
      margin-top: 0.15rem;
    }

    .up {
      color: var(--green);
    }

    .dn {
      color: var(--red);
    }

    .room-grid {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 0.35rem;
      margin-bottom: 0.9rem;
    }

    .rc {
      aspect-ratio: 1;
      border-radius: 5px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.58rem;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.15s;
    }

    .rc:hover {
      transform: scale(1.1);
    }

    .occ {
      background: rgba(14, 165, 233, 0.18);
      border: 1px solid rgba(14, 165, 233, 0.35);
      color: var(--sky-dark);
    }

    .vac {
      background: rgba(16, 185, 129, 0.15);
      border: 1px solid rgba(16, 185, 129, 0.3);
      color: var(--green);
    }

    .maint {
      background: rgba(239, 68, 68, 0.12);
      border: 1px solid rgba(239, 68, 68, 0.25);
      color: var(--red);
    }

    .legend-row {
      display: flex;
      gap: 0.8rem;
      font-size: 0.68rem;
      color: var(--slate);
      margin-bottom: 0.8rem;
      font-weight: 500;
    }

    .ld {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      display: inline-block;
      margin-right: 0.25rem;
    }

    .act-row {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      padding: 0.45rem 0;
      border-bottom: 1px solid rgba(0, 146, 209, 0.12);
      font-size: 0.72rem;
    }

    .act-row:last-child {
      border-bottom: none;
    }

    .av {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: var(--sky-light);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.62rem;
      font-weight: 700;
      flex-shrink: 0;
    }

    .ai {
      flex: 1;
    }

    .an {
      font-weight: 600;
      color: var(--white);
    }

    .as {
      font-size: 0.65rem;
      color: var(--slate);
      font-weight: 400;
    }

    .ab {
      padding: 0.12rem 0.45rem;
      border-radius: 3px;
      font-size: 0.62rem;
      font-weight: 600;
    }

    .bg-g {
      background: rgba(16, 185, 129, 0.15);
      color: var(--green);
    }

    .bg-o {
      background: rgba(245, 158, 11, 0.15);
      color: var(--orange);
    }

    .bg-b {
      background: rgba(14, 165, 233, 0.15);
      color: var(--sky);
    }

    .float-c {
      position: absolute;
      background: #FFFFFF;
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 0.7rem 0.9rem;
      box-shadow: 0 8px 28px rgba(0, 92, 160, 0.18);
      animation: float 4s ease-in-out infinite;
    }

    .fc1 {
      bottom: -18px;
      left: -36px;
      animation-delay: 0s;
    }

    .fc2 {
      top: 55px;
      right: -28px;
      animation-delay: 2s;
    }

    .fc-icon {
      font-size: 1.1rem;
      margin-bottom: 0.2rem;
      color: var(--sky);
      display: flex;
      align-items: center;
    }

    .fc-num {
      font-family: 'Fraunces', serif;
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--orange);
    }

    .fc-sub {
      font-size: 0.68rem;
      color: var(--slate);
    }

    section {
      position: relative;
      z-index: 1;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 2rem;
    }

    .sec {
      padding: 3rem 0;
    }

    #standout {
      padding-top: 0;
    }


    .sec-eye {
      font-size: 0.75rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--sky-dark);
      font-weight: 600;
      margin-bottom: 0.9rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .sec-eye::before {
      content: '';
      width: 22px;
      height: 2px;
      background: var(--sky-dark);
      display: inline-block;
    }

    .sec-title {
      font-size: clamp(1.7rem, 3.5vw, 2.7rem);
      color: var(--white);
    }

    .logos-strip {
      padding: 2.2rem 0;
      background: var(--sky-light);
      border-top: 1px solid var(--border-sub);
      border-bottom: 1px solid var(--border-sub);
    }

    .logos-label {
      text-align: center;
      font-size: 0.78rem;
      color: var(--slate);
      margin-bottom: 1.4rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .logos-row {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 3rem;
      flex-wrap: wrap;
    }

    .logo-item {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: var(--slate);
      font-weight: 600;
      font-size: 0.9rem;
      opacity: 0.65;
      transition: opacity 0.2s;
    }

    .logo-item:hover {
      opacity: 1;
    }

    .probs {
      background: linear-gradient(to bottom, #EDF6FC, #FFFFFF);
    }

    .probs-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0;
      margin-top: 3rem;
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
    }

    .prob-item {
      padding: 1.6rem 1.8rem;
      border-bottom: 1px solid rgba(0, 146, 209, 0.1);
      border-right: 1px solid rgba(0, 146, 209, 0.1);
      transition: background 0.2s;
      display: flex;
      gap: 1rem;
      align-items: flex-start;
      background: #fff;
    }

    .prob-item:hover {
      background: var(--sky-light);
    }

    .prob-item:nth-child(2n) {
      border-right: none;
    }

    .prob-item:nth-last-child(-n+2) {
      border-bottom: none;
    }

    .prob-num {
      font-family: 'Fraunces', serif;
      font-size: 1.8rem;
      color: rgba(0, 146, 209, 0.25);
      font-weight: 700;
      line-height: 1;
      flex-shrink: 0;
      width: 2rem;
    }

    .prob-title {
      font-weight: 600;
      font-size: 0.9rem;
      margin-bottom: 0.3rem;
      color: var(--white);
    }

    .prob-desc {
      font-size: 0.82rem;
      color: var(--slate);
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.2rem;
      margin-top: 3rem;
    }

    .feat-card {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 14px;
      padding: 1.6rem;
      transition: all 0.3s;
      box-shadow: 0 2px 12px rgba(0, 146, 209, 0.07);
      cursor: pointer;
    }

    .feat-card:hover {
      border-color: var(--sky);
      transform: translateY(-4px);
      box-shadow: 0 8px 28px rgba(0, 146, 209, 0.15);
    }

    a.feat-card {
      text-decoration: none;
      color: inherit;
    }

    .feat-icon-w {
      width: 46px;
      height: 46px;
      background: var(--sky-light);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      border: 1px solid var(--border);
    }

    .feat-title {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      font-family: 'Lexend', sans-serif;
      color: var(--white);
    }

    .feat-desc {
      font-size: 0.85rem;
      color: var(--slate);
      line-height: 1.6;
    }

    .feat-view {
      display: flex;
      justify-content: center;
      margin-top: 2.5rem;
    }

    /* Pill-style trial CTA button */
    .trial-pill-btn {
      display: inline-flex;
      align-items: center;
      background: #FFFFFF;
      border: 2px solid #F0A014;
      border-radius: 50px;
      padding: 0.5rem 0.5rem 0.5rem 2rem;
      gap: 1rem;
      box-shadow: 0 4px 20px rgba(240, 160, 20, 0.2);
      transition: box-shadow 0.25s, transform 0.25s;
    }

    .trial-pill-btn:hover {
      box-shadow: 0 8px 32px rgba(240, 160, 20, 0.3);
      transform: translateY(-2px);
    }

    .trial-pill-text {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--white);
      white-space: nowrap;
    }

    .trial-pill-cta {
      background: #F0A014;
      color: #FFFFFF;
      font-size: 1rem;
      font-weight: 700;
      padding: 0.75rem 1.75rem;
      border-radius: 50px;
      text-decoration: none;
      white-space: nowrap;
      transition: background 0.2s, transform 0.2s;
      display: inline-block;
    }

    .trial-pill-cta:hover {
      background: #D4880A;
      transform: scale(1.03);
    }

    @media (max-width: 480px) {
      .trial-pill-btn {
        flex-direction: column;
        border-radius: 20px;
        padding: 1.25rem 1.5rem;
        text-align: center;
        gap: 0.75rem;
      }
    }

    .solutions-bg {
      background: linear-gradient(to bottom, #FFFFFF, var(--sky-light));
    }

    .solutions-intro {
      max-width: 680px;
      margin-top: 0.8rem;
      color: var(--slate);
      font-size: 0.95rem;
    }

    .sol-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.2rem;
      margin-top: 3rem;
    }

    .sol-card {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 16px;
      padding: 2rem;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
      box-shadow: 0 2px 16px rgba(0, 146, 209, 0.08);
    }

    .sol-card:hover {
      border-color: var(--sky);
      transform: translateY(-3px);
      box-shadow: 0 8px 32px rgba(0, 146, 209, 0.15);
    }

    .sol-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--sky), transparent);
      opacity: 0;
      transition: opacity 0.3s;
    }

    .sol-card:hover::before {
      opacity: 1;
    }

    .sol-tag {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      background: var(--sky-light);
      border: 1px solid var(--border);
      color: var(--sky-dark);
      font-size: 0.72rem;
      font-weight: 600;
      padding: 0.25rem 0.7rem;
      border-radius: 4px;
      margin-bottom: 1rem;
    }

    .sol-title {
      font-family: 'Lexend', sans-serif;
      font-size: 1.05rem;
      font-weight: 700;
      margin-bottom: 0.4rem;
    }

    .sol-sub {
      font-size: 0.85rem;
      color: var(--slate);
      margin-bottom: 1.2rem;
    }

    .sol-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
    }

    .sol-list li {
      display: flex;
      align-items: flex-start;
      gap: 0.5rem;
      font-size: 0.84rem;
      color: var(--slate);
    }

    .sol-list .ck {
      color: var(--orange);
      flex-shrink: 0;
      margin-top: 2px;
    }

    .sol-link {
      font-size: 0.84rem;
      color: var(--sky-dark);
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      transition: gap 0.2s;
    }

    .sol-link:hover {
      gap: 0.7rem;
    }

    .sol-link-orange {
      color: var(--orange-dark);
      border-color: var(--orange-dark);
    }

    /* --- Alternating image/text row layout for solutions --- */
    .sol-row {
      display: grid;
      grid-template-columns: 45% 1fr;
      gap: 3rem;
      align-items: center;
      background: #fff;
      border-radius: 20px;
      padding: 2rem 2.5rem;
      margin-bottom: 1.75rem;
      max-width: 920px;
      margin-left: auto;
      margin-right: auto;
      box-shadow: 0 2px 20px rgba(14, 165, 233, 0.07);
    }

    .sol-row-reverse {
      background: #fff9f2;
    }

    .sol-row-reverse .sol-row-img {
      order: 2;
    }

    .sol-row-reverse .sol-row-content {
      order: 1;
    }

    .sol-row-img {
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .sol-row-img img {
      width: 100%;
      height: auto;
      border-radius: 12px;
      display: block;
      object-fit: cover;
    }

    .sol-row-content .sol-tag {
      font-size: 0.78rem;
    }

    .sol-row-content .sol-title {
      font-size: clamp(1.15rem, 2vw, 1.5rem);
      line-height: 1.3;
      margin-bottom: 0.6rem;
    }

    .sol-row-content .sol-sub {
      margin-bottom: 1rem;
    }

    .sol-row-content .sol-link {
      margin-top: 1.2rem;
      font-size: 0.9rem;
      border: 1.5px solid var(--sky-dark);
      padding: 0.5rem 1.2rem;
      border-radius: 8px;
      display: inline-flex;
      transition: background 0.2s, color 0.2s, gap 0.2s;
    }

    .sol-row-content .sol-link:hover {
      background: var(--sky-dark);
      color: #fff;
    }

    .sol-row-content .sol-link-orange {
      border-color: var(--orange-dark);
    }

    .sol-row-content .sol-link-orange:hover {
      background: var(--orange-dark);
      color: #fff;
    }

    @media (max-width: 768px) {
      .sol-row {
        grid-template-columns: 1fr;
        gap: 2rem;
        padding: 1.5rem;
      }

      .sol-row-reverse .sol-row-img {
        order: 0;
      }

      .sol-row-reverse .sol-row-content {
        order: 1;
      }
    }

    .standout-grid {
      display: grid;
      grid-template-columns: 1fr 1.1fr;
      gap: 4rem;
      align-items: center;
      margin-top: 3rem;
    }

    .standout-tag {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: rgba(240, 160, 20, 0.1);
      border: 1px solid rgba(240, 160, 20, 0.3);
      color: var(--orange-dark);
      font-size: 0.75rem;
      font-weight: 600;
      padding: 0.3rem 0.75rem;
      border-radius: 4px;
      margin-bottom: 1rem;
    }

    .standout-title {
      font-size: clamp(1.5rem, 3vw, 2.2rem);
      margin-bottom: 1rem;
    }

    .standout-desc {
      font-size: 0.92rem;
      color: var(--slate);
      margin-bottom: 2rem;
      line-height: 1.7;
    }

    .feature-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.9rem;
    }

    .feature-list li {
      display: flex;
      align-items: flex-start;
      gap: 0.9rem;
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 10px;
      padding: 0.9rem 1rem;
      transition: border-color 0.2s;
      box-shadow: 0 1px 6px rgba(0, 146, 209, 0.07);
    }

    .feature-list li:hover {
      border-color: var(--sky);
    }

    .fl-icon {
      font-size: 1.3rem;
      flex-shrink: 0;
      margin-top: 1px;
    }

    .fl-title {
      font-weight: 600;
      font-size: 0.9rem;
      margin-bottom: 0.2rem;
    }

    .fl-desc {
      font-size: 0.82rem;
      color: var(--slate);
      line-height: 1.55;
    }

    .standout-mock {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 12px 40px rgba(0, 146, 209, 0.15);
    }

    .mock-header {
      background: #E0F4FD !important;
      padding: 0.55rem 0.9rem !important;
      border-bottom: 1px solid var(--border-sub) !important;
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      box-sizing: border-box !important;
      line-height: 1 !important;
      margin: 0 !important;
    }

    .mock-title {
      font-size: 0.7rem !important;
      color: var(--slate) !important;
      font-weight: 600 !important;
      letter-spacing: 0.05em !important;
      text-transform: uppercase !important;
      margin: 0 !important;
      padding: 0 !important;
      line-height: 1.2 !important;
    }

    .mock-export {
      background: var(--sky);
      color: white;
      font-size: 0.68rem;
      font-weight: 700;
      padding: 0.35rem 0.75rem;
      border-radius: 6px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      transition: background 0.2s;
    }

    .mock-export:hover {
      background: var(--sky-dark);
    }

    .mock-body {
      padding: 1rem !important;
      margin: 0 !important;
    }

    .mock-row {
      display: flex !important;
      align-items: center !important;
      gap: 0.75rem !important;
      padding: 0.6rem 0.75rem !important;
      border-radius: 8px !important;
      margin-bottom: 0.4rem !important;
      background: #E0F4FD !important;
      border: 1px solid rgba(0,146,209,0.12) !important;
      font-size: 0.78rem !important;
      transition: background 0.15s !important;
      list-style: none !important;
    }

    .mock-row:hover {
      background: #BAE8FA !important;
    }

    .mock-av {
      width: 30px !important;
      height: 30px !important;
      min-width: 30px !important;
      border-radius: 50% !important;
      flex-shrink: 0 !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 0.68rem !important;
      font-weight: 700 !important;
      border: 1px solid rgba(0,146,209,0.25) !important;
      line-height: 1 !important;
      margin: 0 !important;
      padding: 0 !important;
    }

    .mock-info {
      flex: 1 !important;
      min-width: 0 !important;
      margin: 0 !important;
      padding: 0 !important;
    }

    .mock-name {
      font-weight: 600 !important;
      color: #0F2133 !important;
      margin: 0 0 0.1rem !important;
      padding: 0 !important;
      font-size: 0.8rem !important;
      line-height: 1.3 !important;
    }

    .mock-meta {
      font-size: 0.68rem !important;
      color: #7A98B2 !important;
      margin: 0 !important;
      padding: 0 !important;
      line-height: 1.3 !important;
    }

    .status-badge {
      padding: 0.18rem 0.5rem !important;
      border-radius: 4px !important;
      font-size: 0.65rem !important;
      font-weight: 700 !important;
      white-space: nowrap !important;
      flex-shrink: 0 !important;
      display: inline-block !important;
      margin: 0 !important;
      line-height: 1.4 !important;
    }

    .s-green {
      background: rgba(16, 185, 129, 0.15) !important;
      color: #059669 !important;
    }

    .s-orange {
      background: rgba(245, 158, 11, 0.15) !important;
      color: #F0A014 !important;
    }

    .s-red {
      background: rgba(239, 68, 68, 0.12) !important;
      color: #DC2626 !important;
    }

    .mock-footer {
      padding: 0.75rem 1rem !important;
      border-top: 1px solid rgba(0,146,209,0.25) !important;
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      margin: 0 !important;
    }

    .mock-count {
      font-size: 0.72rem !important;
      color: #0F2133 !important;
      font-weight: 500 !important;
      margin: 0 !important;
    }

    .mock-btn {
      background: linear-gradient(135deg, #0092D1, #0079B8) !important;
      color: white !important;
      font-size: 0.72rem !important;
      font-weight: 700 !important;
      padding: 0.35rem 0.9rem !important;
      border-radius: 6px !important;
      cursor: pointer !important;
      display: flex !important;
      align-items: center !important;
      gap: 0.3rem !important;
      margin: 0 !important;
      text-decoration: none !important;
      border: none !important;
      line-height: 1.4 !important;
    }

    /* ── Benefits SiteMinder-style layout ── */
    .benefits-layout {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 5rem;
      align-items: center;
      margin-top: 0;
    }

    .benefits-left {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    .benefits-left .sec-title {
      text-align: left;
      margin-bottom: 2rem;
    }

    .benefits-ctas {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .benefits-right {
      display: flex;
      flex-direction: column;
    }

    .benefit-row {
      display: flex;
      align-items: center;
      gap: 1.2rem;
      padding: 1.2rem 0;
      border-bottom: 1px solid var(--border-sub);
    }

    .benefit-row:first-child {
      border-top: 1px solid var(--border-sub);
    }

    .ben-icon-wrap {
      width: 52px;
      height: 52px;
      border-radius: 12px;
      background: linear-gradient(135deg, #c8f5b0, #a8e680);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      flex-shrink: 0;
    }

    .ben-title {
      font-size: 1rem;
      font-weight: 600;
      color: var(--white);
    }

    /* Keep ben-desc hidden (removed from HTML) */
    .ben-desc {
      display: none;
    }

    .audience-bg {
      background: linear-gradient(to bottom, var(--sky-light), #EDF6FC);
    }

    .audience-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 1rem;
      margin-top: 3rem;
    }

    .aud-card {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 12px;
      padding: 1.5rem;
      text-align: center;
      transition: all 0.3s;
      box-shadow: 0 2px 8px rgba(0, 146, 209, 0.07);
    }

    .aud-card:hover {
      border-color: var(--sky);
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(0, 146, 209, 0.15);
    }

    .aud-icon {
      font-size: 2rem;
      margin-bottom: 0.7rem;
      color: var(--sky);
    }

    .aud-title {
      font-size: 0.85rem;
      font-weight: 600;
      line-height: 1.4;
    }

    .cta-section {
      background: linear-gradient(135deg, #0079B8, #0092D1, #00ADEF);
      border-top: 1px solid var(--border-sub);
      border-bottom: 1px solid var(--border-sub);
      position: relative;
      overflow: hidden;
    }

    .cta-glow {
      position: absolute;
      width: 600px;
      height: 400px;
      background: radial-gradient(ellipse, rgba(0, 146, 209, 0.15) 0%, transparent 70%);
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      pointer-events: none;
    }

    .cta-inner {
      text-align: center;
      padding: 6rem 2rem;
      position: relative;
      z-index: 1;
    }

    .cta-title {
      font-size: clamp(1.9rem, 4vw, 3rem);
      margin-bottom: 1rem;
      color: #FFFFFF;
    }

    .cta-sub {
      font-size: 1rem;
      color: rgba(255, 255, 255, 0.85);
      margin-bottom: 2.5rem;
      max-width: 540px;
      margin-left: auto;
      margin-right: auto;
    }

    .cta-btns {
      display: flex;
      gap: 1rem;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn-ghost-white {
      color: #fff;
      border-color: rgba(255, 255, 255, 0.4);
    }

    .btn-ghost-white:hover {
      color: var(--sky) !important;
      border-color: var(--sky) !important;
    }

    .cta-note {
      font-size: 0.78rem;
      color: rgba(255, 255, 255, 0.7);
      margin-top: 1.5rem;
    }

    .trust-row {
      display: flex;
      gap: 2rem;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 2rem;
    }

    .trust-item {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.82rem;
      color: rgba(255, 255, 255, 0.85);
    }

    .trust-check {
      color: #6EF0C4;
    }

    footer {
      background: #0F2133;
      padding: 4rem 2rem 2rem;
      border-top: 1px solid rgba(0, 146, 209, 0.3);
    }

    .footer-wrap {
      max-width: 1200px;
      margin: 0 auto;
    }

    .footer-top {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 3rem;
      margin-bottom: 3rem;
    }

    .footer-brand p {
      font-size: 0.85rem;
      color: #7A98B2;
      max-width: 260px;
      line-height: 1.6;
      margin-top: 0.8rem;
    }

    .footer-col h4 {
      font-size: 0.82rem;
      font-weight: 700;
      letter-spacing: 0.06em;
      margin-bottom: 1rem;
      color: #FFFFFF;
    }

    .footer-col ul {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.55rem;
    }

    .footer-col a {
      font-size: 0.83rem;
      color: #7A98B2;
      text-decoration: none;
      transition: color 0.2s;
    }

    .footer-col a:hover {
      color: #BAE8FA;
    }

    .footer-bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 0.78rem;
      color: #7A98B2;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(18px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-7px);
      }
    }

    @keyframes pulse {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0.4;
      }
    }

    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }

    @media (max-width: 1024px) {
      .hero-content {
        grid-template-columns: 1fr;
      }

      .hero-visual {
        display: none;
      }

      .features-grid {
        grid-template-columns: 1fr 1fr;
      }

      .standout-grid {
        grid-template-columns: 1fr;
      }

      .benefits-layout {
        grid-template-columns: 1fr;
        gap: 2.5rem;
      }

      .audience-grid {
        grid-template-columns: repeat(3, 1fr);
      }

      .footer-top {
        grid-template-columns: 1fr 1fr;
      }

      .probs-grid {
        grid-template-columns: 1fr;
      }

      .prob-item {
        border-right: none;
      }

      .prob-item:nth-last-child(-n+2) {
        border-bottom: 1px solid var(--border-sub);
      }

      .prob-item:last-child {
        border-bottom: none;
      }
    }

    /* ===== HAMBURGER MENU STYLES ===== */
    .hamburger-btn {
      display: none;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      gap: 5px;
      width: 40px;
      height: 40px;
      background: none;
      border: none;
      cursor: pointer;
      padding: 6px;
      border-radius: 8px;
      transition: background 0.2s;
      flex-shrink: 0;
    }

    .hamburger-btn:hover {
      background: var(--sky-light);
    }

    .hamburger-btn span {
      display: block;
      width: 22px;
      height: 2px;
      background: var(--white);
      border-radius: 2px;
      transition: all 0.3s ease;
    }

    .hamburger-btn.open span:nth-child(1) {
      transform: translateY(7px) rotate(45deg);
    }

    .hamburger-btn.open span:nth-child(2) {
      opacity: 0;
      transform: scaleX(0);
    }

    .hamburger-btn.open span:nth-child(3) {
      transform: translateY(-7px) rotate(-45deg);
    }

    /* Mobile menu overlay */
    .mobile-menu {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 99;
      background: #fff;
      overflow-y: auto;
      padding-top: 64px;
      transform: translateX(100%);
      transition: transform 0.3s ease;
    }

    .mobile-menu.open {
      transform: translateX(0);
    }

    .mobile-menu-inner {
      padding: 1rem 1.5rem 2rem;
    }

    .mobile-nav-item {
      border-bottom: 1px solid var(--border-sub);
    }

    .mobile-nav-link {
      font-weight: 600 !important;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1rem 0;
      color: var(--white);
      font-size: 0.95rem;

      text-decoration: none;
      cursor: pointer;
      background: none;
      border: none;
      width: 100%;
      text-align: left;
      transition: color 0.2s;
    }

    .mobile-nav-link:hover {
      color: var(--sky);
    }

    .mobile-nav-link svg {
      transition: transform 0.25s;
      flex-shrink: 0;
    }

    .mobile-nav-item.expanded .mobile-nav-link svg {
      transform: rotate(180deg);
    }

    .mobile-dropdown {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
    }

    .mobile-nav-item.expanded .mobile-dropdown {
      max-height: 500px;
    }

    .mobile-dropdown a {
      display: block;
      padding: 0.6rem 0.75rem 0.6rem 1.25rem;
      font-size: 0.85rem;
      color: var(--slate);
      text-decoration: none;
      border-radius: 6px;
      transition: background 0.15s, color 0.15s;
    }

    .mobile-dropdown a:hover {
      background: var(--sky-light);
      color: var(--sky);
    }

    .mobile-menu-actions {
      display: flex;
      gap: 0.75rem;
      margin-top: 1.5rem;
      padding-top: 1.5rem;
      border-top: 1px solid var(--border-sub);
    }

    .mobile-menu-actions .btn-ghost {
      flex: 1;
      justify-content: center;
      padding: 0.75rem 1rem;
      font-size: 0.9rem;
    }

    .mobile-menu-actions .nav-cta {
      flex: 1;
      text-align: center;
      padding: 0.75rem 1rem;
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {
      .nav-links {
        display: none;
      }

      .hamburger-btn {
        display: flex;
      }

      .mobile-menu {
        display: block;
      }

      #main-nav>.nav-cta {
        display: none;
      }

      /* Shrink logo on mobile */
      .nav-logo img {
        height: 32px !important;
      }

      /* Nav layout: logo left, cta + hamburger right */
      nav {
        padding: 0.75rem 1rem;
        gap: 0;
      }

      .nav-cta {
        white-space: nowrap;
        padding: 0.5rem 0.85rem;
        font-size: 0.8rem;
        margin-right: 0.5rem;
      }

      .sol-grid {
        grid-template-columns: 1fr;
      }

      .features-grid {
        grid-template-columns: 1fr;
      }

      .audience-grid {
        grid-template-columns: 1fr 1fr;
      }

      .footer-top {
        grid-template-columns: 1fr;
      }

      .hero-stats {
        flex-wrap: wrap;
        gap: 1.5rem;
      }
    }


    /* ===== DETAIL PAGE STYLES ===== */
    #app-detail {
      display: none;
    }

    #app-main {
      display: block;
    }

    body.detail-mode #app-detail {
      display: block;
    }

    body.detail-mode #app-main {
      display: none;
    }

    /* ---- Detail Hero Banner ---- */
    .dp-hero {
      position: relative;
      background: #05101E;
      padding: 4rem 2rem 3rem 4rem;
      overflow: hidden;
      min-height: 324px;
      display: flex;
      align-items: center;
    }

    .dp-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    .dp-hero-inner {
      max-width: 780px;
      margin: 0;
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: 1fr;
      gap: 4rem;
      align-items: center;
      width: 100%;
    }

    .dp-hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.35rem 0.9rem;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.3);
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 1.2rem;
    }

    .dp-hero-title {
      font-size: clamp(2rem, 4vw, 3rem);
      color: #FFFFFF;
      line-height: 1.15;
      margin-bottom: 1rem;
    }

    .dp-hero-sub {
      font-size: 1.05rem;
      color: rgba(255, 255, 255, 0.82);
      line-height: 1.7;
      margin-bottom: 2rem;
      max-width: 580px;
    }

    .dp-hero-cta {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .dp-hero-cta .btn-white {
      background: #1565C0;
      color: #FFFFFF;
      padding: 0.9rem 2.2rem;
      border-radius: 10px;
      font-weight: 700;
      font-size: 0.95rem;
      text-decoration: none;
      transition: all 0.2s;
      border: 2px solid transparent;
    }

    .dp-hero-cta .btn-white:hover {
      background: #0D47A1;
      color: #FFFFFF;
      border-color: transparent;
    }

    .dp-hero-cta .btn-outline-white {
      background: transparent;
      color: rgba(255, 255, 255, 0.9);
      padding: 0.85rem 2rem;
      border-radius: 10px;
      font-weight: 600;
      font-size: 0.95rem;
      text-decoration: none;
      border: 2px solid rgba(255, 255, 255, 0.4);
      transition: all 0.2s;
    }

    .dp-hero-cta .btn-outline-white:hover {
      border-color: rgba(255, 255, 255, 0.8);
      color: #FFFFFF;
    }

    .dp-hero-visual {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 16px;
      padding: 2rem;
      backdrop-filter: blur(8px);
    }

    .dp-stats-grid {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .dp-stat-box {
      text-align: center;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      padding: 1rem 0.5rem;
    }

    .dp-stat-val {
      font-family: 'Fraunces', serif;
      font-size: 1.6rem;
      font-weight: 700;
      color: #FFFFFF;
      line-height: 1;
    }

    .dp-stat-lbl {
      font-size: 0.72rem;
      color: rgba(255, 255, 255, 0.7);
      margin-top: 0.3rem;
    }

    .dp-hero-note {
      font-size: 0.78rem;
      color: rgba(255, 255, 255, 0.6);
      text-align: center;
      font-style: italic;
    }

    /* ---- Overview 4-cards section ---- */
    .dp-overview {
      background: linear-gradient(180deg, #EAF4FB 0%, #FFFFFF 100%);
      padding: 4rem 2rem;
    }

    .dp-overview-inner {
      max-width: 960px;
      margin: 0 auto;
    }

    .dp-section-label {
      font-size: 0.72rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--sky-dark);
      font-weight: 700;
      text-align: center;
      margin-bottom: 0.5rem;
    }

    .dp-section-title {
      text-align: center;
      font-size: clamp(1.6rem, 3vw, 2.2rem);
      color: var(--sky-dark);
      margin-bottom: 2rem;
    }

    .dp-cards-4 {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.5rem;
    }

    .dp-card {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 16px;
      padding: 1.8rem 2rem 2rem;
      transition: all 0.25s;
      box-shadow: 0 2px 12px rgba(0, 146, 209, 0.06);
    }

    .dp-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(0, 146, 209, 0.14);
      border-color: rgba(0, 146, 209, 0.25);
    }

    .dp-card-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.4rem;
    }

    .dp-card-title {
      font-size: 1.05rem;
      font-weight: 700;
      margin-bottom: 0.6rem;
      color: #0F2133;
    }

    .dp-card-desc {
      font-size: 0.875rem;
      color: var(--slate-light);
      line-height: 1.65;
    }

    /* ---- Alternating feature sections ---- */
    .dp-feature-section {
      padding: 4rem 2rem;
    }

    .dp-feature-section {
      background: #FFFFFF;
    }

    .dp-feature-section.alt-bg {
      background: #F4F8FF;
    }

    .dp-feature-inner {
      max-width: 960px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: center;
    }

    .dp-feature-inner.reverse {
      direction: rtl;
    }

    .dp-feature-inner.reverse>* {
      direction: ltr;
    }

    .dp-feature-text {}

    .dp-feature-label {
      font-size: 0.72rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--sky);
      font-weight: 700;
      margin-bottom: 0.75rem;
    }

    .dp-feature-title {
      font-size: clamp(1.4rem, 2.5vw, 1.9rem);
      color: var(--white);
      margin-bottom: 1rem;
      line-height: 1.3;
    }

    .dp-feature-desc {
      font-size: 0.9rem;
      color: var(--slate-light);
      line-height: 1.75;
      margin-bottom: 1.5rem;
    }

    .dp-feature-list {
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
    }

    .dp-feature-list-item {
      display: flex;
      align-items: flex-start;
      gap: 0.75rem;
      font-size: 0.87rem;
      color: var(--slate-light);
      line-height: 1.55;
    }

    .dp-feature-list-item .dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--sky);
      flex-shrink: 0;
      margin-top: 5px;
    }

    .dp-feature-img {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
      position: relative;
    }

    .dp-feature-img img {
      width: 100%;
      height: auto;
      display: block;
      border-radius: 12px;
    }

    .dp-mock-screen {
      background: linear-gradient(135deg, #1A3A5C, #0092D1);
      border-radius: 16px;
      padding: 1.5rem;
      min-height: 280px;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .dp-mock-header {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 8px;
      padding: 0.6rem 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .dp-mock-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
    }

    .dp-mock-dot.r {
      background: #FF5F57;
    }

    .dp-mock-dot.y {
      background: #FEBC2E;
    }

    .dp-mock-dot.g {
      background: #28C840;
    }

    .dp-mock-title-bar {
      flex: 1;
      background: rgba(255, 255, 255, 0.15);
      height: 8px;
      border-radius: 4px;
    }

    .dp-mock-row {
      background: rgba(255, 255, 255, 0.08);
      border-radius: 8px;
      padding: 0.75rem 1rem;
      display: flex;
      gap: 0.75rem;
      align-items: center;
    }

    .dp-mock-row-icon {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.15);
      flex-shrink: 0;
    }

    .dp-mock-row-lines {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 0.3rem;
    }

    .dp-mock-line {
      height: 7px;
      border-radius: 3px;
      background: rgba(255, 255, 255, 0.2);
    }

    .dp-mock-line.short {
      width: 55%;
    }

    .dp-mock-line.medium {
      width: 75%;
    }

    .dp-mock-line.long {
      width: 90%;
    }

    .dp-mock-badge {
      padding: 0.2rem 0.6rem;
      border-radius: 20px;
      font-size: 0.65rem;
      font-weight: 700;
      letter-spacing: 0.06em;
    }

    .dp-mock-badge.green {
      background: rgba(5, 150, 105, 0.3);
      color: #6EE7B7;
    }

    .dp-mock-badge.blue {
      background: rgba(0, 146, 209, 0.3);
      color: #BAE8FA;
    }

    .dp-mock-badge.orange {
      background: rgba(240, 160, 20, 0.3);
      color: #FCD34D;
    }



    /* ---- Support / Team section ---- */
    .dp-support-section {
      background: linear-gradient(135deg, #F0F8FD 0%, #EAF4FB 100%);
      padding: 5rem 2rem;
    }

    .dp-support-inner {
      max-width: 960px;
      margin: 0 auto;
    }

    /* Top: centered heading + subtitle */
    .dp-support-heading {
      text-align: center;
      margin-bottom: 3.5rem;
    }

    .dp-support-heading h2 {
      font-family: 'Fraunces', serif;
      font-size: clamp(1.8rem, 3.5vw, 2.6rem);
      color: var(--sky-dark);
      line-height: 1.25;
      margin-bottom: 1.2rem;
    }

    .dp-support-heading p {
      font-size: 0.95rem;
      color: var(--slate-light);
      max-width: 620px;
      margin: 0 auto;
      line-height: 1.75;
    }

    /* Bottom: image left + checklist right */
    .dp-support-body {
      display: grid;
      grid-template-columns: 340px 1fr;
      gap: 3rem;
      align-items: center;
    }

    .dp-support-img {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 32px rgba(0, 146, 209, 0.12);
      background: linear-gradient(135deg, #BAE8FA, #EAF4FB);
      aspect-ratio: 4/3;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dp-support-img-inner {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    /* Placeholder illustration when no real image */
    .dp-support-placeholder {
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 1rem;
      padding: 2rem;
      background: linear-gradient(135deg, #EAF4FB 0%, #FFFFFF 100%);
    }

    .dp-support-placeholder-icon {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: linear-gradient(135deg, #0079B8, #0092D1);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.8rem;
      box-shadow: 0 8px 24px rgba(0, 146, 209, 0.3);
    }

    .dp-support-placeholder p {
      font-size: 1rem;
      font-weight: 600;
      color: var(--white);
      text-align: center;
    }

    .dp-support-checklist {
      display: flex;
      flex-direction: column;
      gap: 1.1rem;
    }

    .dp-support-check-item {
      display: flex;
      align-items: flex-start;
      gap: 0.9rem;
      font-size: 0.9rem;
      color: var(--slate-light);
      line-height: 1.6;
    }

    .dp-check-icon {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: var(--sky);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      color: #FFFFFF;
      margin-top: 1px;
    }

    /* ---- CTA Banner ---- */
    .dp-cta-banner {
      background: linear-gradient(135deg, #002D55, #0079B8 60%, #0092D1);
      padding: 5rem 2rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .dp-cta-banner::before {
      content: '';
      position: absolute;
      width: 600px;
      height: 300px;
      background: radial-gradient(ellipse, rgba(255, 255, 255, 0.06) 0%, transparent 70%);
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }

    .dp-cta-inner {
      max-width: 600px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .dp-cta-title {
      font-size: clamp(1.6rem, 3.5vw, 2.4rem);
      color: #FFFFFF;
      margin-bottom: 1rem;
    }

    .dp-cta-sub {
      font-size: 0.95rem;
      color: rgba(255, 255, 255, 0.8);
      line-height: 1.7;
      margin-bottom: 2rem;
    }

    .dp-cta-btns {
      display: flex;
      gap: 1rem;
      justify-content: center;
      flex-wrap: wrap;
    }

    /* ---- FAQ section ---- */
    .dp-faq-section {
      background: #FFFFFF;
      padding: 4rem 2rem;
    }

    .dp-faq-inner {
      max-width: 900px;
      margin: 0 auto;
    }

    .dp-faq-item {
      border: 1px solid var(--border-sub);
      border-radius: 12px;
      margin-bottom: 0.75rem;
      overflow: hidden;
      transition: box-shadow 0.2s;
    }

    .dp-faq-item:hover {
      box-shadow: 0 4px 16px rgba(0, 146, 209, 0.1);
    }

    .dp-faq-q {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.2rem 1.5rem;
      background: none;
      border: none;
      cursor: pointer;
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--white);
      text-align: left;
      gap: 1rem;
      font-family: 'Lexend', sans-serif;
    }

    .dp-faq-icon {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: var(--sky-light);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      color: var(--sky-dark);
      font-size: 1.1rem;
      line-height: 1;
      transition: transform 0.25s;
    }

    .dp-faq-item.open .dp-faq-icon {
      transform: rotate(45deg);
    }

    .dp-faq-a {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease, padding 0.3s;
      font-size: 0.88rem;
      color: var(--slate-light);
      line-height: 1.7;
      padding: 0 1.5rem;
    }

    .dp-faq-item.open .dp-faq-a {
      max-height: 200px;
      padding: 0 1.5rem 1.2rem;
    }



    /* ---- Detail page Footer ---- */
    .dp-footer {
      background: #0F2133;
      padding: 4rem 2rem 2rem;
      border-top: 1px solid rgba(0, 146, 209, 0.3);
    }

    .dp-footer-wrap {
      max-width: 1200px;
      margin: 0 auto;
    }

    .dp-footer-top {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 3rem;
      margin-bottom: 3rem;
    }

    .dp-footer-logo {
      font-size: 1.5rem;
      font-weight: 700;
      font-family: 'Fraunces', serif;
      margin-bottom: 0.8rem;
      letter-spacing: -0.01em;
    }

    .dp-footer-brand p {
      font-size: 0.85rem;
      color: #7A98B2;
      max-width: 260px;
      line-height: 1.65;
      margin-top: 0.4rem;
    }

    .dp-footer-col h4 {
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.07em;
      text-transform: uppercase;
      margin-bottom: 1rem;
      color: #FFFFFF;
    }

    .dp-footer-col ul {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.6rem;
    }

    .dp-footer-col a {
      font-size: 0.83rem;
      color: #7A98B2;
      text-decoration: none;
      transition: color 0.2s;
    }

    .dp-footer-col a:hover {
      color: #BAE8FA;
    }

    .dp-footer-bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 2rem;
      border-top: 1px solid rgba(0, 146, 209, 0.2);
      font-size: 0.78rem;
      color: #7A98B2;
    }

    /* ---- Responsive ---- */
    @media (max-width: 900px) {
      .dp-hero-inner {
        grid-template-columns: 1fr;
      }

      .dp-hero-visual {
        display: none;
      }

      .dp-cards-4 {
        grid-template-columns: 1fr;
      }

      .dp-feature-inner,
      .dp-feature-inner.reverse {
        grid-template-columns: 1fr;
        direction: ltr;
      }


      .dp-support-body {
        grid-template-columns: 1fr;
      }

      .dp-footer-top {
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
      }
    }

    @media (max-width: 600px) {
      .dp-hero {
        padding: 7rem 1.5rem 3rem;
      }

      .dp-cards-4 {
        grid-template-columns: 1fr;
      }

      .dp-footer-top {
        grid-template-columns: 1fr;
        gap: 2rem;
      }

      .dp-footer-bottom {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
      }

      .dp-stats-grid {
        grid-template-columns: 1fr 1fr 1fr;
      }

      .dp-cta-btns {
        flex-direction: column;
        align-items: center;
      }

      .dp-hero-cta {
        flex-direction: column;
      }

      .dp-feature-section {
        padding: 2.5rem 1.25rem;
      }

      .dp-overview,

      .dp-support-section,
      .dp-faq-section,
      .dp-cta-banner {
        padding: 2.5rem 1.25rem;
      }

      .dp-support-img {
        display: none;
      }

    }

    /* ---- Detail page entry animation ---- */
    @keyframes dpSlideUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    body.detail-mode #app-detail {
      animation: dpSlideUp 0.4s ease both;
    }

    /* ---- Scrollbar styling for detail page ---- */
    body.detail-mode ::-webkit-scrollbar {
      width: 6px;
    }

    body.detail-mode ::-webkit-scrollbar-track {
      background: var(--navy);
    }

    body.detail-mode ::-webkit-scrollbar-thumb {
      background: rgba(0, 146, 209, 0.4);
      border-radius: 3px;
    }

    /* ---- Global Floating Action Buttons ---- */
    @keyframes fab-pulse {
      0% {
        box-shadow: 0 0 0 0 var(--pulse-color), 0 4px 14px rgba(0, 0, 0, 0.22);
      }

      65% {
        box-shadow: 0 0 0 14px rgba(0, 0, 0, 0), 0 4px 14px rgba(0, 0, 0, 0.22);
      }

      100% {
        box-shadow: 0 0 0 0 rgba(0, 0, 0, 0), 0 4px 14px rgba(0, 0, 0, 0.22);
      }
    }

    .global-float-btns {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .global-float-btns a {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-decoration: none;
      animation: fab-pulse 2.2s ease-out infinite;
      transition: transform 0.2s;
    }

    .global-float-btns a:hover {
      transform: scale(1.12);
      animation-play-state: paused;
    }

    .global-float-messenger {
      background: linear-gradient(135deg, #c040fb 0%, #0084ff 100%);
      --pulse-color: rgba(120, 60, 255, 0.45);
      animation-delay: 0s;
    }

    .global-float-zalo {
      background: #0088FF;
      --pulse-color: rgba(0, 136, 255, 0.45);
      animation-delay: 0.5s;
    }

    .global-float-phone {
      background: #0066CC;
      --pulse-color: rgba(0, 102, 204, 0.45);
      animation-delay: 1s;
    }

    @media (max-width: 600px) {
      .global-float-btns {
        bottom: 1.5rem;
        right: 1.5rem;
        gap: 0.8rem;
      }

      .global-float-btns a {
        width: 50px;
        height: 50px;
      }
    }

    /* ---- Progress bar at top of detail page ---- */
    /* ====== Contact Page ====== */
    .contact-hero {
      position: relative;
      min-height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 9rem 2rem 4rem;
      background:
        linear-gradient(rgba(5, 10, 30, 0.58), rgba(5, 10, 30, 0.58)),
        url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1400&q=80&auto=format&fit=crop') center/cover no-repeat;
      overflow: hidden;
    }

    .contact-hero h1 {
      font-size: clamp(2.4rem, 5vw, 3.6rem);
      color: #fff;
      font-family: 'Fraunces', serif;
      font-weight: 700;
      letter-spacing: -0.01em;
      margin: 0;
    }

    .contact-hero-line {
      width: 56px;
      height: 2px;
      background: rgba(255, 255, 255, 0.55);
      margin: 1.1rem auto 0;
      border-radius: 2px;
    }

    .contact-form-section {
      background: white;
      padding: 5rem 2rem 4.5rem;
    }

    .contact-form-inner {
      max-width: 680px;
      margin: 0 auto;
    }

    .contact-form-inner>h2 {
      font-size: clamp(1.6rem, 3vw, 2.1rem);
      color: var(--sky-dark);
      font-family: 'Fraunces', serif;
      text-align: center;
      margin-bottom: 0.7rem;
    }

    .contact-form-inner>p {
      text-align: center;
      color: #6b7280;
      font-size: 0.93rem;
      line-height: 1.7;
      margin-bottom: 2.5rem;
    }

    .contact-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.25rem;
      margin-bottom: 1.25rem;
    }

    .contact-field {
      display: flex;
      flex-direction: column;
      margin-bottom: 1.25rem;
    }

    .contact-field label {
      font-size: 0.81rem;
      color: #6b7280;
      font-weight: 500;
      margin-bottom: 0.45rem;
      letter-spacing: 0.02em;
    }

    .contact-field input,
    .contact-field textarea {
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      padding: 0.78rem 1rem;
      color: #1f2937;
      font-size: 0.93rem;
      font-family: inherit;
      outline: none;
      transition: border-color 0.18s;
    }

    .contact-field input::placeholder,
    .contact-field textarea::placeholder {
      color: #94a3b8;
    }

    .contact-field input:focus,
    .contact-field textarea:focus {
      border-color: #0079B8;
    }

    .contact-field textarea {
      resize: vertical;
      min-height: 130px;
    }

    .contact-submit-btn {
      display: block;
      width: 100%;
      padding: 1rem;
      background: #1565C0;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 700;
      font-family: inherit;
      cursor: pointer;
      letter-spacing: 0.06em;
      transition: background 0.2s;
      margin-top: 0.3rem;
    }

    .contact-submit-btn:hover {
      background: #0D47A1;
    }

    .contact-map-section {
      background: #f8fafc;
      padding: 4rem 2rem 5rem;
    }

    .contact-map-inner {
      max-width: 900px;
      margin: 0 auto;
    }

    .contact-map-address {
      text-align: center;
      margin-bottom: 2rem;
    }

    .contact-map-address h3 {
      font-size: 1.15rem;
      font-weight: 700;
      color: #1a2332;
      line-height: 1.7;
    }

    .contact-map-embed {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 6px 28px rgba(0, 0, 0, 0.10);
    }

    .contact-map-embed iframe {
      width: 100%;
      height: 420px;
      border: none;
      display: block;
    }

    @media (max-width: 640px) {
      .contact-row {
        grid-template-columns: 1fr;
        gap: 0;
      }
    }

    /* ====== PRICING PAGE ====== */
    .pricing-hero {
      background: linear-gradient(135deg, #0F2133 0%, #005A8A 60%, #0092D1 100%);
      padding: 6rem 2rem 4rem;
      text-align: center;
      color: white;
      position: relative;
      overflow: hidden;
    }

    .pricing-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
      background-size: 48px 48px;
      mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%);
    }

    .pricing-hero-inner {
      position: relative;
      z-index: 1;
      max-width: 700px;
      margin: 0 auto;
    }

    .pricing-hero h1 {
      font-size: clamp(2rem, 4vw, 3rem);
      color: white;
      margin-bottom: 1rem;
    }

    .pricing-hero p {
      font-size: 1.1rem;
      color: rgba(255, 255, 255, 0.82);
      line-height: 1.7;
    }

.pricing-badge-save {
      background: var(--orange);
      color: white;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.15rem 0.55rem;
      border-radius: 20px;
      margin-left: 0.3rem;
    }

    .toggle-switch {
      position: relative;
      width: 48px;
      height: 26px;
      cursor: pointer;
    }

    .toggle-switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .toggle-slider {
      position: absolute;
      inset: 0;
      background: rgba(255, 255, 255, 0.25);
      border-radius: 26px;
      transition: 0.3s;
    }

    .toggle-slider::before {
      content: '';
      position: absolute;
      width: 20px;
      height: 20px;
      left: 3px;
      top: 3px;
      background: white;
      border-radius: 50%;
      transition: 0.3s;
    }

    .toggle-switch input:checked+.toggle-slider {
      background: var(--orange);
    }

    .toggle-switch input:checked+.toggle-slider::before {
      transform: translateX(22px);
    }

    .pricing-section {
      padding: 4rem 2rem;
      background: var(--navy);
    }

    .pricing-inner {
      max-width: 1150px;
      margin: 0 auto;
    }

    .pricing-subtitle {
      text-align: center;
      color: var(--sky);
      font-weight: 700;
      font-size: 0.875rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 0.5rem;
    }

    .pricing-title {
      text-align: center;
      font-size: clamp(1.6rem, 3vw, 2.2rem);
      color: var(--white);
      margin-bottom: 0.75rem;
      padding-bottom: 2rem;
    }

    .pricing-desc {
      text-align: center;
      color: var(--slate);
      max-width: 560px;
      margin: 0 auto 3rem;
      font-size: 0.95rem;
    }

    .pricing-cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.5rem;
      align-items: stretch;
    }

    .pricing-card {
      background: white;
      border-radius: 16px;
      border: 2px solid var(--border-sub);
      padding: 2rem;
      display: flex;
      flex-direction: column;
      transition: box-shadow 0.25s, transform 0.25s;
    }

    .pricing-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 48px rgba(0, 146, 209, 0.14);
    }

    .pricing-card.featured {
      border-color: var(--sky);
      box-shadow: 0 8px 40px rgba(0, 146, 209, 0.18);
      position: relative;
    }

    .pricing-card.featured::before {
      content: 'Phổ biến nhất';
      position: absolute;
      top: -1px;
      right: 1.5rem;
      background: var(--sky);
      color: white;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.25rem 0.75rem;
      border-radius: 0 0 8px 8px;
      letter-spacing: 0.04em;
    }

    .pricing-card-header {
      margin-bottom: 1.5rem;
    }

    .pricing-tier {
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--slate);
      margin-bottom: 0.35rem;
    }

    .pricing-card.featured .pricing-tier {
      color: var(--sky);
    }

    .pricing-price {
      display: flex;
      align-items: flex-end;
      gap: 0.25rem;
      margin-bottom: 0.25rem;
    }

    .pricing-amount {
      font-size: 2.6rem;
      font-weight: 800;
      color: var(--white);
      font-family: 'Lexend', sans-serif;
      line-height: 1;
    }

    .pricing-currency {
      font-size: 1rem;
      color: var(--slate);
      margin-bottom: 0.4rem;
    }

    .pricing-period {
      font-size: 0.85rem;
      color: var(--slate);
    }

    .pricing-rooms {
      font-size: 0.82rem;
      color: var(--slate-light);
      margin-top: 0.4rem;
    }

    .pricing-card-desc {
      font-size: 0.85rem;
      color: var(--slate);
      line-height: 1.6;
      margin-bottom: 1.5rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid var(--border-sub);
    }

    .pricing-features {
      list-style: none;
      flex: 1;
      margin-bottom: 2rem;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
    }

    .pricing-features li {
      font-size: 0.85rem;
      color: var(--slate-light);
      display: flex;
      align-items: flex-start;
      gap: 0.6rem;
    }

    .pricing-features li .check {
      width: 18px;
      height: 18px;
      border-radius: 50%;
      background: rgba(5, 150, 105, 0.1);
      color: #059669;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 1px;
    }

    .pricing-features li .check svg {
      width: 10px;
      height: 10px;
    }

    .pricing-features li.muted {
      color: var(--slate);
      opacity: 0.55;
    }

    .pricing-features li.muted .check {
      background: rgba(0, 0, 0, 0.05);
      color: var(--slate);
    }

    .pricing-btn {
      display: block;
      text-align: center;
      padding: 0.85rem 1rem;
      border-radius: 10px;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      border: none;
      transition: all 0.2s;
      text-decoration: none;
    }

    .pricing-btn-ghost {
      background: transparent;
      border: 2px solid var(--border);
      color: var(--sky);
    }

    .pricing-btn-ghost:hover {
      background: var(--sky-light);
      border-color: var(--sky);
    }

    .pricing-btn-primary {
      background: linear-gradient(135deg, var(--sky), var(--sky-dark));
      color: white;
      box-shadow: 0 4px 16px rgba(0, 146, 209, 0.3);
    }

    .pricing-btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(0, 146, 209, 0.4);
    }

    .pricing-btn-orange {
      background: linear-gradient(135deg, var(--orange), var(--orange-dark));
      color: white;
      box-shadow: 0 4px 16px rgba(240, 160, 20, 0.3);
    }

    .pricing-btn-orange:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(240, 160, 20, 0.4);
    }

    .pricing-note {
      text-align: center;
      margin-top: 2.5rem;
      color: var(--slate);
      font-size: 0.85rem;
    }

    .pricing-note a {
      color: var(--sky);
      text-decoration: none;
    }

    .pricing-compare {
      padding: 3rem 2rem 4rem;
      background: white;
    }

    .pricing-compare-inner {
      max-width: 950px;
      margin: 0 auto;
    }

    .pricing-compare h2 {
      text-align: center;
      font-size: 1.6rem;
      color: var(--white);
      margin-bottom: 2.5rem;
    }

    .compare-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.875rem;
    }

    .compare-table th {
      padding: 0.75rem 1rem;
      text-align: center;
      font-weight: 700;
      color: var(--slate-light);
      border-bottom: 2px solid var(--border-sub);
    }

    .compare-table th:first-child {
      text-align: left;
    }

    .compare-table th.featured-col {
      color: var(--sky);
    }

    .compare-table td {
      padding: 0.7rem 1rem;
      border-bottom: 1px solid var(--border-sub);
      color: var(--slate-light);
    }

    .compare-table td:first-child {
      font-weight: 500;
      color: var(--white);
    }

    .compare-table td:not(:first-child) {
      text-align: center;
    }

    .compare-table tr:hover {
      background: var(--sky-light);
    }

    .compare-table .cat-row td {
      background: var(--navy);
      color: var(--sky);
      font-weight: 700;
      font-size: 0.78rem;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      padding: 0.5rem 1rem;
    }

    .check-yes {
      color: #059669;
      font-size: 1.1rem;
    }

    .check-no {
      color: #ccc;
      font-size: 1.1rem;
    }

    .pricing-faq {
      padding: 3rem 2rem 4rem;
      background: var(--navy);
    }

    .pricing-faq-inner {
      max-width: 760px;
      margin: 0 auto;
    }

    .pricing-faq h2 {
      text-align: center;
      font-size: 1.6rem;
      color: var(--white);
      margin-bottom: 2rem;
    }

    .pfaq-item {
      border-bottom: 1px solid var(--border-sub);
    }

    .pfaq-q {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.1rem 0;
      cursor: pointer;
      font-weight: 500;
      color: var(--white);
      font-size: 0.95rem;
      gap: 1rem;
    }

    .pfaq-q svg {
      flex-shrink: 0;
      transition: transform 0.25s;
      color: var(--sky);
    }

    .pfaq-item.open .pfaq-q svg {
      transform: rotate(180deg);
    }

    .pfaq-a {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
      color: var(--slate-light);
      font-size: 0.875rem;
      line-height: 1.75;
    }

    .pfaq-item.open .pfaq-a {
      max-height: 300px;
      padding-bottom: 1rem;
    }

    @media (max-width: 900px) {
      .pricing-cards {
        grid-template-columns: 1fr;
        max-width: 440px;
        margin: 0 auto;
      }

      .pricing-card.featured {
        order: -1;
      }

      .compare-table {
        font-size: 0.78rem;
      }

      .compare-table th,
      .compare-table td {
        padding: 0.55rem 0.5rem;
      }
    }

    /* ====== REGISTRATION PAGE ====== */
    .reg-hero {
      background: linear-gradient(135deg, #E8F6FD 0%, #F4F8FF 100%);
      padding: 5.5rem 2rem 3rem;
      text-align: center;
    }

    .reg-hero h1 {
      font-size: clamp(1.8rem, 3.5vw, 2.6rem);
      color: var(--sky-dark);
      margin-bottom: 0.75rem;
    }

    .reg-hero p {
      color: var(--slate-light);
      font-size: 0.95rem;
      max-width: 500px;
      margin: 0 auto;
    }

    .reg-section {
      margin-top: 86px;
      min-height: calc(100vh - 86px);
      padding: 2.25rem;
      background: linear-gradient(160deg, #f0f8ff 0%, #ffffff 100%);
    }

    .reg-inner {
      max-width: 1120px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
      align-items: start;
    }

    .reg-form-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 8px 40px rgba(0, 146, 209, 0.12);
      padding: 2.5rem;
    }

    .reg-form-card h2 {
      font-size: 1.4rem;
      color: var(--white);
      margin-bottom: 0.5rem;
    }

    .reg-form-card p {
      font-size: 0.875rem;
      color: var(--slate);
      margin-bottom: 2rem;
    }

    .reg-plan-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      background: var(--sky-light);
      color: var(--sky-dark);
      font-size: 0.8rem;
      font-weight: 600;
      padding: 0.3rem 0.75rem;
      border-radius: 20px;
      margin-bottom: 1.5rem;
      border: 1px solid var(--border);
    }

    .reg-field {
      margin-bottom: 1.25rem;
    }

    .reg-field label {
      display: block;
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--slate-light);
      margin-bottom: 0.4rem;
    }

    .reg-field input,
    .reg-field select {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.5px solid var(--border);
      border-radius: 10px;
      font-family: inherit;
      font-size: 0.9rem;
      color: var(--white);
      background: white;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .reg-field input:focus,
    .reg-field select:focus {
      border-color: var(--sky);
      box-shadow: 0 0 0 3px rgba(0, 146, 209, 0.12);
    }

    .reg-field input::placeholder {
      color: var(--slate);
    }

    .reg-submit-btn {
      width: 100%;
      padding: 0.95rem;
      background: linear-gradient(135deg, var(--sky), var(--sky-dark));
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.2s;
      margin-top: 0.5rem;
    }

    .reg-submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(0, 146, 209, 0.4);
    }

    .reg-disclaimer {
      font-size: 0.75rem;
      color: var(--slate);
      text-align: center;
      margin-top: 1rem;
      line-height: 1.5;
    }

    .reg-partners {
      padding-top: 0.5rem;
    }

    .reg-partners h3 {
      font-size: 1.1rem;
      color: var(--white);
      margin-bottom: 1rem;
      text-align: center;
    }

    .reg-partner-list {
      display: flex;
      flex-direction: column;
      gap: 0.6rem;
    }

    .reg-partner-row {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 0.6rem;
    }

    .reg-partner-item {
      background: white;
      border-radius: 10px;
      border: 1px solid var(--border-sub);
      padding: 0.5rem 0.4rem;
      box-shadow: 0 2px 8px rgba(0, 146, 209, 0.08);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 58px;
    }

    .reg-partner-item svg {
      width: 100%;
      height: auto;
      max-height: 44px;
      display: block;
    }

    @media (max-width: 820px) {
      .reg-section {
        margin-top: 74px;
        min-height: calc(100vh - 74px);
        padding: 1.5rem;
      }

      .reg-inner {
        grid-template-columns: 1fr;
        gap: 2.5rem;
      }

      .reg-partner-item {
        min-height: 52px;
      }
    }

    @media (max-width: 480px) {
      .reg-section {
        padding: 1rem;
      }

      .reg-partner-row {
        gap: 0.4rem;
      }

      .reg-partner-item {
        min-height: 46px;
        padding: 0.4rem 0.3rem;
      }
    }

    /* ====== BLOG PAGES ====== */
    /* Breadcrumb — sits below fixed nav (nav ≈ 65px), no sticky */
    .blog-page-container {
      background: #fff;
      min-height: 100vh;
    }

    .blog-breadcrumb-bar {
      background: #fff;
      padding-top: 72px;
    }

    .blog-breadcrumb-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 22px 1.5rem 8px;
      font-size: 0.875rem;
      color: #555;
      display: flex;
      align-items: center;
      gap: 0.35rem;
      flex-wrap: wrap;
    }

    .blog-breadcrumb-inner a {
      color: #222;
      text-decoration: none;
      transition: color 0.2s;
    }

    .blog-breadcrumb-inner a:hover {
      color: var(--sky);
    }

    .blog-breadcrumb-sep {
      color: #aaa;
      font-size: 0.8rem;
    }

    .blog-breadcrumb-current {
      color: #222;
      font-weight: 500;
    }

    /* Card */
    .blog-card {
      display: flex;
      flex-direction: column;
      background: #fff;
      border-radius: 10px;
      border: 1px solid #e8e8e8;
      overflow: hidden;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
      text-decoration: none;
    }

    .blog-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 28px rgba(0, 0, 0, 0.10);
    }

    .blog-card-img-wrap {
      overflow: hidden;
      width: 100%;
      aspect-ratio: 16/9;
      position: relative;
    }

    .blog-card-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.45s ease;
    }

    .blog-card:hover .blog-card-img {
      transform: scale(1.06);
    }

    .blog-card-content {
      padding: 0.9rem 1rem 1rem;
      display: flex;
      flex-direction: column;
      flex: 1;
      background: #fff;
    }

    .blog-card-category {
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: #111;
      margin-bottom: 0.45rem;
    }

    .blog-card-title {
      font-size: 0.975rem;
      font-weight: 700;
      color: #111;
      line-height: 1.45;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      margin-bottom: 0.5rem;
      transition: color 0.2s;
    }

    .blog-card:hover .blog-card-title {
      color: var(--sky);
    }

    .blog-card-date {
      font-size: 0.8rem;
      color: #888;
      margin-top: auto;
    }

    .blog-empty {
      text-align: center;
      padding: 4rem 1rem;
      grid-column: 1 / -1;
    }

    .blog-empty p {
      font-size: 1rem;
      color: #888;
    }

    @media (max-width: 768px) {

      .blog-section-grid,
      .blog-section-grid--wide {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 480px) {

      .blog-section-grid,
      .blog-section-grid--wide {
        grid-template-columns: 1fr;
      }
    }

    /* ====== BLOG KIOTVIET-STYLE LAYOUT ====== */
    .blog-page-wrap {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem 1.5rem 3rem;
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 3rem;
      align-items: start;
      background: #fff;
    }

    .blog-cat-section {
      margin-bottom: 3.5rem;
    }

    .blog-cat-section:last-child {
      margin-bottom: 0;
    }

    .blog-section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding-bottom: 0.75rem;
      border-bottom: 2px solid var(--sky);
    }

    .blog-section-header h2 {
      font-size: 1.3rem;
      font-weight: 700;
      color: #111;
      margin: 0;
    }

    .blog-section-viewall {
      font-size: 0.875rem;
      font-weight: 600;
      color: #111;
      text-decoration: none;
      white-space: nowrap;
      display: flex;
      align-items: center;
      gap: 0.3rem;
      transition: color 0.2s, gap 0.2s;
    }

    .blog-section-viewall:hover {
      color: var(--sky);
      gap: 0.5rem;
    }

    .blog-section-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
    }

    /* Sidebar */
    .blog-page-sidebar {
      position: sticky;
      top: 80px;
    }

    .blog-sidebar-box {
      background: #fff;
      border: 1px solid #e8e8e8;
      border-radius: 10px;
      padding: 1.25rem 1.5rem;
      margin-bottom: 1.5rem;
    }

    .blog-sidebar-box h3 {
      font-size: 1rem;
      font-weight: 700;
      color: #111;
      margin-bottom: 1rem;
      padding-bottom: 0.6rem;
      border-bottom: 1px solid #e8e8e8;
    }

    .blog-sidebar-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    .blog-sidebar-list li {
      padding: 0.6rem 0;
      border-bottom: 1px solid #f0f0f0;
    }

    .blog-sidebar-list li:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }

    .blog-sidebar-list li a {
      font-size: 0.875rem;
      color: #222;
      text-decoration: none;
      line-height: 1.45;
      display: block;
      transition: color 0.2s;
    }

    .blog-sidebar-list li a:hover {
      color: var(--sky);
    }

    /* Category detail view (single category) */
    .blog-cat-detail-header {
      margin-bottom: 1.5rem;
    }

    .blog-cat-detail-header h2 {
      font-size: 1.6rem;
      font-weight: 700;
      color: #111;
      margin: 0;
    }

    .blog-section-grid--wide {
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
      display: grid;
    }

    @media (max-width: 900px) {
      .blog-page-wrap {
        grid-template-columns: 1fr;
        gap: 2rem;
      }

      .blog-page-sidebar {
        position: static;
      }
    }

    @media (max-width: 600px) {

      .blog-section-grid,
      .blog-section-grid--wide {
        grid-template-columns: 1fr;
      }

      .blog-page-wrap {
        padding: 2rem 1rem;
      }
    }
  </style>

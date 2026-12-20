<?php

function getIcon($name)
{
    switch ($name) {
        case "telegram":
            return '<svg viewBox="0 0 24 24">
              <path
                d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.7.8l-4.8-3.6-2.3 2.2c-.3.3-.5.5-1 .5l.3-4.9 8.9-8c.4-.3-.1-.5-.6-.2L6.5 13.1l-4.7-1.5c-1-.3-1-1 .2-1.5l18.5-7.1c.9-.3 1.6.2 1.4 1.3Z"
              /></svg
          >';

        case "facebook":
            return '<svg viewBox="0 0 24 24">
              <path
                d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21h3.1Z"
              /></svg
          >';

        case "youtube":
            return '<svg viewBox="0 0 24 24">
              <path
                d="M22 8.2c-.2-1.5-.9-2.6-2.4-2.8C17.2 5 12 5 12 5s-5.2 0-7.6.4C2.9 5.6 2.2 6.7 2 8.2 1.8 9.6 1.8 12 1.8 12s0 2.4.2 3.8c.2 1.5.9 2.6 2.4 2.8C6.8 19 12 19 12 19s5.2 0 7.6-.4c1.5-.2 2.2-1.3 2.4-2.8.2-1.4.2-3.8.2-3.8s0-2.4-.2-3.8ZM10 15V9l5.2 3L10 15Z"
              /></svg
          >';

        case "tiktok":
            return '<svg viewBox="0 0 24 24">
              <path
                d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.1v12.4a2.6 2.6 0 1 1-2.6-2.6c.3 0 .5 0 .8.1V9.7a5.7 5.7 0 1 0 4.9 5.7V9.1a7.4 7.4 0 0 0 4.3 1.4V7.4a4.3 4.3 0 0 1-3.2-1.6Z"
              /></svg
          >';

        case "location":
            return '<svg viewBox="0 0 24 24">
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
            <circle cx="12" cy="10" r="2.5" /></svg
          >';

        case "phone":
            return '<svg viewBox="0 0 24 24">
            <path
              d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"
            /></svg
          >';

        case "email":
            return '<svg viewBox="0 0 24 24">
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-10 6L2 7" /></svg
          >';

        case "shield":
            return '<svg viewBox="0 0 24 24">
            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" />
            <path d="m9 12 2 2 4-4" /></svg
          >';

        case "church":
            return '<svg
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="1.8"
        >
          <path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg
        >';

        case "hero-cross":
            return '<svg
          class="home-hero__cross"
          viewBox="0 0 48 48"
          fill="none"
          stroke="currentColor"
          stroke-width=".5"
        >
          <path d="M24 17V10.5M24 16.5 31.5 24 24 31.5 16.5 24Z" />
          <circle cx="24" cy="7" r="2.6" />
          <circle cx="20.2" cy="10" r="1.9" />
          <circle cx="27.8" cy="10" r="1.9" />
          <circle cx="24" cy="24" r="2.2" />
          <path d="M24 16.5v-3M24 11.6l1 1M24 11.6l-1 1" />
        </svg>';

        case "stat-users":
            return '<svg viewBox="0 0 24 24">
                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="10" cy="7" r="4" />
                <path
                  d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"
                /></svg
            >';

        case "stat-book":
            return '<svg viewBox="0 0 24 24">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                <path
                  d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"
                />
                <path d="M8 7h8M8 11h8" /></svg
            >';

        case "heart":
            return '<svg viewBox="0 0 24 24">
                <path
                  d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"
                /></svg
            >';

        case "small-cross":
            return '<svg viewBox="0 0 24 24">
                <path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg
            >';

        case "cross":
            return '<svg viewBox="0 0 48 48">
                <path d="M24 17V10.5M24 16.5 31.5 24 24 31.5 16.5 24Z" />
                <circle cx="24" cy="7" r="2.6" />
                <circle cx="20.2" cy="10" r="1.9" />
                <circle cx="27.8" cy="10" r="1.9" />
                <circle cx="24" cy="24" r="2.2" /></svg
              >';

        case "clock":
            return '<svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" /></svg
                  >';

        case "calendar":
            return '<svg viewBox="0 0 24 24">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path d="M16 3v4M8 3v4M3 10h18" /></svg
                  >';

        case "users":
            return '<svg viewBox="0 0 24 24">
                      <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                      <circle cx="10" cy="7" r="4" />
                      <path
                        d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"
                      /></svg
                    >';

        case "crown":
            return '<svg viewBox="0 0 24 24">
                  <path d="m3 7 5 4 4-7 4 7 5-4-2 11H5L3 7Z" />
                  <path d="M5 21h14M7 15h10" /></svg
                >';

        case "prayer":
            return '<svg viewBox="0 0 24 24">
                  <path
                    d="M12 7c-1.4-3.6-5-3.1-5 0 0 1.5 1.1 2.3 2.4 2.9C6 9.6 4 12 5.4 14.3c1.3 2.1 4.1 1.6 6.6-.7 2.5 2.3 5.3 2.8 6.6.7 1.4-2.3-.6-4.7-4-4.4C16 9.3 17 8.5 17 7c0-3.1-3.6-3.6-5 0Z"
                  />
                  <path d="M12 7v14M7 21h10" /></svg
                >';

        case "book-cover":
            return '<svg viewBox="0 0 24 24">
                  <path
                    d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v18H6.5A2.5 2.5 0 0 1 4 18.5v-13Z"
                  />
                  <path d="M4 6h13M8 10h8M8 14h8" /></svg
                >';

        case "shield-cross":
            return '<svg viewBox="0 0 24 24">
                  <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" />
                  <path d="M12 7v10M8.5 10.5h7" /></svg
                >';

        case "plant":
            return '<svg viewBox="0 0 24 24">
                  <path
                    d="M12 12c-2-4-6-6-9-5 1 4 4 7 9 7M12 12c2-4 6-6 9-5-1 4-4 7-9 7M12 12v9M8 21h8"
                  /></svg
                >';

        case "sun":
            return '<svg viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="4" />
                  <path
                    d="M12 2v3M12 19v3M4.9 4.9 7 7m10 10 2.1 2.1M2 12h3m14 0h3M4.9 19.1 7 17m10-10 2.1-2.1"
                  /></svg
                >';

        case "notebook":
            return '<svg viewBox="0 0 24 24">
                  <path d="M5 3h14v18H5zM8 7h8M8 11h8M8 15h5" />
                  <path d="M8 3v18" /></svg
                >';

        case "music":
            return '<svg viewBox="0 0 24 24">
                  <path d="M9 18V5l12-2v13" />
                  <circle cx="6" cy="18" r="3" />
                  <circle cx="18" cy="16" r="3" /></svg
                >';

        case "family-crown":
            return '<svg viewBox="0 0 24 24"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>';

        case "target":
            return '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 16.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 1 1 12 7.5a4.5 4.5 0 1 1 4.5 4.5 4.5 4.5 0 1 1-4.5 4.5"/><path d="M12 7.5V9M7.5 12H9m7.5 0H15m-3 7.5V15"/></svg>';

        case "open-book":
            return '<svg viewBox="0 0 24 24"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>';

        case "shield-outline":
            return '<svg viewBox="0 0 24 24"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>';

        case "scroll":
            return '<svg viewBox="0 0 24 24"><path d="M12.67 19a2 2 0 0 0 1.416-.588l6.154-6.172a6 6 0 0 0-8.49-8.49L5.586 9.914A2 2 0 0 0 5 11.328V18a1 1 0 0 0 1 1z"/><path d="M16 8 2 22"/><path d="M17.5 15H9"/></svg>';

        case "sun-outline":
            return '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>';

        case "scroll-book":
            return '<svg viewBox="0 0 24 24"><path d="M19 17V5a2 2 0 0 0-2-2H4"/><path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3"/></svg>';

        case "music-notes":
            return '<svg viewBox="0 0 24 24"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>';

        case "search":
            return '<svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>';

        case "course-cross":
            return '<svg class="course-card__placeholder-icon" viewBox="0 0 24 24"><path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg>';

        case "course-clock":
            return '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>';

        case "course-calendar":
            return '<svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>';

        case "course-users":
            return '<svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="10" cy="7" r="4" /><path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg>';

        case "decorative-cross":
            return '<svg
        class="decorative-cross"
        viewBox="0 0 240 240"
        xmlns="http://www.w3.org/2000/svg"
      >
        <g
          fill="none"
          stroke="currentColor"
          stroke-width="2.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M120 60 L180 120 L120 180 L60 120 Z" />
          <circle cx="120" cy="120" r="12" />
          <path d="M120 60 V20" />
          <path d="M120 180 V220" />
          <path d="M60 120 H20" />
          <path d="M180 120 H220" />
          <circle cx="120" cy="20" r="14" />
          <circle cx="88" cy="42" r="11" />
          <circle cx="152" cy="42" r="11" />
          <circle cx="120" cy="220" r="14" />
          <circle cx="88" cy="198" r="11" />
          <circle cx="152" cy="198" r="11" />
          <circle cx="20" cy="120" r="14" />
          <circle cx="42" cy="88" r="11" />
          <circle cx="42" cy="152" r="11" />
          <circle cx="220" cy="120" r="14" />
          <circle cx="198" cy="88" r="11" />
          <circle cx="198" cy="152" r="11" />
          <path d="M80 80 L65 65" />
          <path d="M160 80 L175 65" />
          <path d="M80 160 L65 175" />
          <path d="M160 160 L175 175" />
          <circle cx="60" cy="60" r="6" />
          <circle cx="180" cy="60" r="6" />
          <circle cx="60" cy="180" r="6" />
          <circle cx="180" cy="180" r="6" />
        </g>
      </svg>';

        case "members":
            return '<svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';

        default:
            return "";
    }
}

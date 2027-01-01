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

        case "dashboard":
            return '<svg viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="5" rx="1"/><rect x="13" y="10" width="8" height="11" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/></svg>';

        case "plus":
            return '<svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>';

        case "eye":
            return '<svg viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>';

        case "edit":
            return '<svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="m16.5 3.5 4 4L8 20l-5 1 1-5Z"/></svg>';

        case "trash":
            return '<svg viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg>';

        case "arrow-left":
            return '<svg viewBox="0 0 24 24"><path d="m12 19-7-7 7-7M5 12h14"/></svg>';

        case "save":
            return '<svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>';

        case "newspaper":
            return '<svg viewBox="0 0 24 24"><path d="M4 4h16v16H5a2 2 0 0 1-2-2V6a2 2 0 0 1 1-2Z"/><path d="M7 8h4v4H7zM14 8h3M14 12h3M7 16h10"/></svg>';

        case "megaphone":
            return '<svg viewBox="0 0 24 24"><path d="m3 11 18-5v12L3 13v-2Z"/><path d="m7 14 2 6h4l-2-5M21 10v4"/></svg>';

        case "logout":
            return '<svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6"/></svg>';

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

        case "user":
            return '<svg viewBox="0 0 24 24"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';

        case "check":
            return '<svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>';

        case "check-circle":
            return '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>';

        case "bell":
            return '<svg viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>';

        case "file-text":
            return '<svg viewBox="0 0 24 24"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8M16 13H8M16 17H8"/></svg>';

        case "file-audio":
            return '<svg viewBox="0 0 24 24"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M12 18v-6l4-1v5"/><circle cx="10" cy="18" r="2"/><circle cx="14" cy="16" r="2"/></svg>';

        case "download":
            return '<svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg>';

        case "lock":
            return '<svg viewBox="0 0 24 24"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';

        case "map-pin":
            return '<svg viewBox="0 0 24 24"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>';

        case "share":
            return '<svg viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.59 13.51 6.83 3.98M15.41 6.51l-6.82 3.98"/></svg>';

        case "close":
            return '<svg viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>';

        default:
            return "";
    }
}

<!-- =====================================================================
     BACK TO TOP (every page) — our # girl pulls the rope and the page
     goes up. Styles: assets/css/rope.css · Animation: assets/js/rope.js
     ===================================================================== -->
<button class="rope" type="button" data-backtop aria-label="Back to top">
  <span class="rope-say" aria-hidden="true">Pull me up!</span>
  <svg viewBox="0 0 120 300" aria-hidden="true">
    <ellipse cx="94" cy="292" rx="30" ry="4" class="rp-shadow" />
    <!-- mount -->
    <rect x="42" y="0" width="36" height="8" rx="3" class="rp-mount" />
    <path d="M52 7v14M68 7v14" class="rp-fork" />
    <!-- rope: base + twist pattern (the twist slides when she pulls) -->
    <path class="rp-rope" d="M46 26A14 14 0 0 1 74 26" />
    <path class="rp-rope" d="M46 26V178" />
    <path class="rp-rope" d="M74 26V214C74 244 60 258 58 272C56 290 82 292 100 287" />
    <path class="rp-twist" d="M46 178V26A14 14 0 0 1 74 26V214C74 244 60 258 58 272C56 290 82 292 100 287" />
    <!-- pulley wheel -->
    <g class="rp-wheel">
      <circle cx="60" cy="26" r="13" class="rp-wh" />
      <path d="M60 15v22M49 26h22" class="rp-spoke" />
      <circle cx="60" cy="26" r="3.6" class="rp-ink" />
    </g>
    <!-- pink "up" badge riding the left rope -->
    <g class="rp-badge"><g class="rp-bob">
      <circle cx="46" cy="152" r="17" class="rp-bd" />
      <path d="M38.5 153.5l7.5-7.5 7.5 7.5M38.5 161.5l7.5-7.5 7.5 7.5" class="rp-chev" />
    </g></g>
    <!-- the girl in the # tee -->
    <g class="rp-guy">
      <g class="rp-body">
        <!-- wide jeans + chunky shoes -->
        <path d="M85 203H113L118 283H100L97.5 231L93 283H70Z" class="rp-jeans" />
        <path d="M89.5 211L80 276M106 211L110.5 276" class="rp-stitch" />
        <path d="M71 277.5H92.6M100.1 277.5H117.6" class="rp-hem" />
        <path d="M66 280H92C95 280 96 283 96 287V290H59C59 284 61 280 66 280Z" class="rp-shoe" />
        <path d="M99 280H113C118 280 121 283 121 287V290H97V284C97 281.5 97.5 280 99 280Z" class="rp-shoe" />
        <path d="M58.5 289.5H96.5M96.5 289.5H121.5" class="rp-sole" />
        <path d="M73 281l3.5 3.5 3.5-3.5 3.5 3.5M104 281l3 3 3-3 3 3" class="rp-lace" />
        <!-- arms reaching up to the rope (behind the jacket, so they can slide) -->
        <g class="rp-arms">
          <!-- orange arm, over the head -->
          <path d="M108 176Q121 150 113 128" class="rp-ol" stroke-width="19.6" />
          <path d="M113 128Q102 113.5 84 112.5" class="rp-ol" stroke-width="14.4" />
          <path d="M108 176Q121 150 113 128" class="rp-sl-o" stroke-width="16" />
          <path d="M113 128Q102 113.5 84 112.5" class="rp-sl-o" stroke-width="10.8" />
          <path d="M84.5 112.6L80.5 112.3" class="rp-ol" stroke-width="12.6" />
          <path d="M84.5 112.6L80.5 112.3" class="rp-cuff-o" stroke-width="9" />
          <circle cx="74.5" cy="112" r="5.4" class="rp-hand" />
          <!-- teal arm -->
          <path d="M89 176Q72 162 76.5 143" class="rp-ol" stroke-width="20" />
          <path d="M89 176Q72 162 76.5 143" class="rp-sl-t" stroke-width="16.4" />
          <path d="M76.4 142L75.8 139" class="rp-ol" stroke-width="12.6" />
          <path d="M76.4 142L75.8 139" class="rp-cuff-t" stroke-width="9" />
          <circle cx="74.5" cy="133.5" r="5.4" class="rp-hand" />
        </g>
        <!-- pink tee with the # + cropped colour-block jacket -->
        <path d="M88 167H108L110.5 206H85.5Z" class="rp-tee" />
        <path d="M86.6 177H109.2M86.2 187H109.8M85.8 197H110.3M92.5 167.5V205.5M98 167.5V205.5M103.5 167.5V205.5" class="rp-grid" />
        <path d="M95.2 180.5l-2.2 14M101.2 180.5l-2.2 14M91.4 185.2h12M90.6 190.2h12" class="rp-hash" />
        <path d="M83 171C86 166 91 165 93 167.5L91.5 206.5H80.6C79.6 193 80.2 180 83 171Z" class="rp-jk-t" />
        <path d="M103 167.5C106 165 111 166 113.4 171C116.2 180 116.6 194 115.6 206.5H104.6Z" class="rp-jk-o" />
        <path d="M104.7 200.5H115.9L115.6 206.5H104.6Z" class="rp-band" />
        <!-- neck, afro, face -->
        <path d="M95.5 158.5V167" class="rp-neck" />
        <g class="rp-afro">
          <circle cx="89" cy="140" r="9.6" /><circle cx="95.5" cy="131.5" r="10.6" /><circle cx="105" cy="130.5" r="10.6" />
          <circle cx="113" cy="138" r="10.1" /><circle cx="115" cy="148.5" r="9.1" /><circle cx="111.5" cy="158" r="8.1" />
          <circle cx="104" cy="144" r="11.6" /><circle cx="91" cy="148.5" r="8.6" />
        </g>
        <g class="rp-hair">
          <circle cx="89" cy="140" r="8" /><circle cx="95.5" cy="131.5" r="9" /><circle cx="105" cy="130.5" r="9" />
          <circle cx="113" cy="138" r="8.5" /><circle cx="115" cy="148.5" r="7.5" /><circle cx="111.5" cy="158" r="6.5" />
          <circle cx="104" cy="144" r="10" /><circle cx="91" cy="148.5" r="7" />
        </g>
        <path d="M86.8 150.5C86.2 144.5 90 141.5 95 141.5C100.6 141.5 103.8 145.5 103.6 151C103.4 157 99.6 160.6 95 160.6C91.4 160.6 88.6 158.6 87.6 155.6L85.8 154.2Z" class="rp-skin" />
        <path d="M89.6 143.4C92 140.4 97.6 140.2 101 142.6C98.4 141.8 95.6 142.4 94.4 144.4C92.8 143.2 91 143 89.6 143.4Z" class="rp-fringe" />
        <path d="M88.4 147.4Q91.4 145.2 94.4 147.6Q91.4 149.6 88.4 147.4Z" class="rp-eye" />
        <circle cx="90.4" cy="147.1" r="1.25" class="rp-ink" />
        <path d="M88.6 144.6Q91.4 143.2 94 144.6" class="rp-brow" />
        <path d="M89.2 155.2Q90.8 156.2 92.6 155.4" class="rp-lip" />
        <circle cx="101.8" cy="155.4" r="1.9" class="rp-ring" />
      </g>
    </g>
  </svg>
</button>

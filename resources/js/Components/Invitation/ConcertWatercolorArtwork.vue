<template>
    <div class="pointer-events-none absolute inset-0 overflow-hidden select-none" aria-hidden="true">
        <!-- Layer 1: Original Hand-Painted Procedural Watercolor Wash & Cold-Press Cotton Paper -->
        <img
            src="/images/concert/watercolor_wash_original.jpg"
            alt=""
            class="absolute inset-0 w-full h-full object-cover"
        />

        <!-- Layer 2: Bespoke Original Vector Musical & Botanical Illustration -->
        <svg
            class="absolute inset-0 w-full h-full"
            viewBox="0 0 750 1050"
            preserveAspectRatio="xMidYMid slice"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >
            <defs>
                <linearGradient id="staffTopGrad" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0%" stop-color="#14253d" stop-opacity="0.88" />
                    <stop offset="45%" stop-color="#3c4f69" stop-opacity="0.7" />
                    <stop offset="80%" stop-color="#8b7042" stop-opacity="0.65" />
                    <stop offset="100%" stop-color="#a8874b" stop-opacity="0.35" />
                </linearGradient>
                <linearGradient id="staffGoldGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#9a7a42" stop-opacity="0.55" />
                    <stop offset="50%" stop-color="#6e5630" stop-opacity="0.72" />
                    <stop offset="100%" stop-color="#3b5e63" stop-opacity="0.55" />
                </linearGradient>
                <linearGradient id="leafTaupe" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#c9b18a" stop-opacity="0.85" />
                    <stop offset="100%" stop-color="#9c8058" stop-opacity="0.72" />
                </linearGradient>
                <linearGradient id="leafIndigo" x1="0" y1="1" x2="1" y2="0">
                    <stop offset="0%" stop-color="#1b314f" stop-opacity="0.92" />
                    <stop offset="100%" stop-color="#4e6d82" stop-opacity="0.78" />
                </linearGradient>
                <linearGradient id="leafSage" x1="0" y1="1" x2="1" y2="0">
                    <stop offset="0%" stop-color="#467c7c" stop-opacity="0.82" />
                    <stop offset="100%" stop-color="#9dc0b9" stop-opacity="0.68" />
                </linearGradient>
            </defs>

            <!-- ================= 1. TOP FLOWING MUSICAL STAFF & CLEFS ================= -->
            <g stroke="url(#staffTopGrad)" stroke-linecap="round">
                <!-- Upper primary sweeping 5-line musical staff -->
                <path d="M -10 88 C 110 70, 210 38, 315 56 C 415 74, 490 95, 620 82 C 675 76, 725 88, 765 104" stroke-width="1.35" />
                <path d="M -10 99 C 110 81, 210 49, 315 67 C 415 85, 490 106, 620 93 C 675 87, 725 99, 765 115" stroke-width="1.2" />
                <path d="M -10 110 C 110 92, 210 60, 315 78 C 415 96, 490 117, 620 104 C 675 98, 725 110, 765 126" stroke-width="1.2" />
                <path d="M -10 121 C 110 103, 210 71, 315 89 C 415 107, 490 128, 620 115 C 675 109, 725 121, 765 137" stroke-width="1.2" />
                <path d="M -10 132 C 110 114, 210 82, 315 100 C 415 118, 490 139, 620 126 C 675 120, 725 132, 765 148" stroke-width="1.35" />

                <!-- Secondary intertwining echo ribbon (counter-melody arc) -->
                <path d="M 165 144 C 245 186, 365 170, 485 134 C 555 113, 625 104, 710 122" stroke-width="1.05" stroke-opacity="0.65" />
                <path d="M 172 153 C 252 195, 372 179, 492 143 C 562 122, 632 113, 715 131" stroke-width="0.95" stroke-opacity="0.58" />
                <path d="M 180 162 C 260 204, 380 188, 500 152 C 570 131, 640 122, 720 140" stroke-width="0.95" stroke-opacity="0.52" />
                <path d="M 188 171 C 268 213, 388 197, 508 161 C 578 140, 648 131, 725 149" stroke-width="0.95" stroke-opacity="0.45" />
            </g>

            <!-- Ornate Calligraphic Treble Clef (Top-Left) -->
            <g transform="translate(36, 40) scale(1.18)" fill="#13233a" stroke="#13233a">
                <path
                    d="M 30 98 C 16 98, 8 88, 10 75 C 12 60, 26 52, 34 40 C 42 28, 40 10, 31 6 C 24 4, 21 15, 22 28 L 28 106 C 29 116, 22 123, 14 121 C 8 119, 6 112, 11 108 C 15 106, 19 109, 18 113"
                    fill="none" stroke-width="3.2" stroke-linecap="round"
                />
                <path
                    d="M 30 98 C 44 97, 49 82, 41 72 C 34 64, 21 68, 20 79 C 19 87, 26 91, 32 88"
                    fill="none" stroke-width="3" stroke-linecap="round"
                />
                <circle cx="14" cy="112" r="3.6" stroke="none" />
            </g>

            <!-- Crisp Sharp Sign & Top Beamed Notes -->
            <g fill="#162842" stroke="#162842" stroke-linecap="round">
                <!-- Sharp sign -->
                <path d="M 103 60 L 101 86 M 111 58 L 109 84 M 97 68 L 116 64 M 96 77 L 115 73" stroke-width="1.8" />

                <!-- Beamed 16th/8th note pair 1 (top-left) -->
                <ellipse cx="148" cy="96" rx="7.5" ry="5.5" transform="rotate(-18 148 96)" stroke="none" />
                <ellipse cx="176" cy="88" rx="7.5" ry="5.5" transform="rotate(-18 176 88)" stroke="none" />
                <path d="M 154 94 L 154 58 M 182 86 L 182 50" stroke-width="2.1" />
                <path d="M 154 58 L 182 50" stroke-width="4.5" />
                <path d="M 154 66 L 182 58" stroke-width="2.6" />

                <!-- Floating eighth note -->
                <ellipse cx="216" cy="76" rx="7" ry="5" transform="rotate(-18 216 76)" stroke="none" />
                <path d="M 222 74 L 222 42 C 231 46, 236 53, 233 61" fill="none" stroke-width="2" />

                <!-- Beamed note pair 2 (curving over violet wash) -->
                <ellipse cx="262" cy="68" rx="6.8" ry="4.8" transform="rotate(-15 262 68)" stroke="none" />
                <ellipse cx="288" cy="73" rx="6.8" ry="4.8" transform="rotate(-15 288 73)" stroke="none" />
                <path d="M 268 67 L 268 38 M 294 72 L 294 43" stroke-width="1.9" />
                <path d="M 268 38 L 294 43" stroke-width="3.8" />
            </g>

            <!-- Golden-ink notes along the mid-top & echo staff -->
            <g fill="#6d5630" stroke="#6d5630" stroke-linecap="round">
                <!-- Bass clef ornament on lower ribbon -->
                <path d="M 196 154 C 194 144, 208 140, 212 150 C 215 159, 206 168, 196 173" fill="none" stroke-width="2.2" />
                <circle cx="198" cy="153" r="2.8" stroke="none" />
                <circle cx="219" cy="148" r="1.9" stroke="none" />
                <circle cx="219" cy="157" r="1.9" stroke="none" />

                <!-- Beamed golden notes sweeping toward top-right -->
                <ellipse cx="352" cy="144" rx="6.5" ry="4.6" transform="rotate(-18 352 144)" stroke="none" />
                <ellipse cx="379" cy="136" rx="6.5" ry="4.6" transform="rotate(-18 379 136)" stroke="none" />
                <ellipse cx="406" cy="129" rx="6.5" ry="4.6" transform="rotate(-18 406 129)" stroke="none" />
                <path d="M 358 142 L 358 109 M 385 134 L 385 102 M 412 127 L 412 95" stroke-width="1.8" />
                <path d="M 358 109 L 412 95" stroke-width="3.6" />
                <path d="M 358 117 L 385 110" stroke-width="2.2" />

                <!-- High note near seafoam wash -->
                <ellipse cx="468" cy="112" rx="6.2" ry="4.4" transform="rotate(-18 468 112)" stroke="none" />
                <path d="M 474 110 L 474 80 C 483 84, 487 91, 484 98" fill="none" stroke-width="1.8" />

                <ellipse cx="526" cy="100" rx="6.2" ry="4.4" transform="rotate(-18 526 100)" stroke="none" />
                <path d="M 532 98 L 532 68" stroke-width="1.8" />
            </g>

            <!-- Acoustic Soundwave Concentric Arcs (Top-Right, echoing music & harmony) -->
            <g stroke="#243f5e" stroke-linecap="round" fill="none" opacity="0.72">
                <path d="M 612 108 A 28 28 0 0 1 612 164" stroke-width="2.2" />
                <path d="M 622 98 A 40 40 0 0 1 622 174" stroke-width="1.9" />
                <path d="M 633 89 A 52 52 0 0 1 633 183" stroke-width="1.6" />
                <path d="M 645 81 A 64 64 0 0 1 645 191" stroke-width="1.3" stroke-opacity="0.75" />
                <path d="M 658 75 A 74 74 0 0 1 658 197" stroke-width="1.0" stroke-opacity="0.55" />
            </g>

            <!-- ================= 2. TOP-RIGHT BOTANICAL LAUREL SPRIG ================= -->
            <g transform="translate(656, 18)">
                <path d="M 46 142 C 42 98, 48 56, 62 10" stroke="#9e8258" stroke-width="1.6" stroke-linecap="round" />
                <path d="M 48 112 C 26 98, 12 80, 8 64 C 24 72, 38 88, 48 112 Z" fill="url(#leafTaupe)" />
                <path d="M 47 86 C 24 68, 16 46, 18 28 C 32 42, 42 62, 47 86 Z" fill="url(#leafTaupe)" />
                <path d="M 51 60 C 36 42, 34 22, 42 6 C 50 22, 54 40, 51 60 Z" fill="url(#leafTaupe)" />
                <path d="M 52 102 C 72 86, 86 68, 90 50 C 74 60, 60 78, 52 102 Z" fill="url(#leafTaupe)" opacity="0.82" />
                <path d="M 54 74 C 74 58, 84 38, 86 22 C 72 34, 60 52, 54 74 Z" fill="url(#leafTaupe)" opacity="0.78" />
            </g>

            <!-- ================= 3. RIGHT MARGIN VERTICAL & ARCHING STAVES ================= -->
            <g stroke="url(#staffGoldGrad)" stroke-linecap="round">
                <!-- Subtle vertical gold-ink staff along right margin -->
                <path d="M 690 190 L 690 895" stroke-width="0.95" stroke-opacity="0.55" />
                <path d="M 700 190 L 700 895" stroke-width="0.95" stroke-opacity="0.6" />
                <path d="M 710 190 L 710 895" stroke-width="0.95" stroke-opacity="0.65" />
                <path d="M 720 190 L 720 895" stroke-width="0.95" stroke-opacity="0.6" />
                <path d="M 730 190 L 730 895" stroke-width="0.95" stroke-opacity="0.55" />

                <!-- Graceful curving diagonal musical ribbon weaving down the right ochre/teal wash -->
                <path d="M 755 340 C 700 415, 645 495, 598 590" stroke-width="1.15" stroke-opacity="0.72" />
                <path d="M 755 352 C 700 427, 645 507, 605 602" stroke-width="1.1" stroke-opacity="0.68" />
                <path d="M 755 364 C 700 439, 645 519, 612 614" stroke-width="1.1" stroke-opacity="0.68" />
                <path d="M 755 376 C 700 451, 645 531, 619 626" stroke-width="1.1" stroke-opacity="0.64" />
                <path d="M 755 388 C 700 463, 645 543, 626 638" stroke-width="1.15" stroke-opacity="0.64" />

                <!-- Lower-right delicate sweeping staff flourish -->
                <path d="M 642 752 C 678 764, 718 768, 756 760" stroke-width="1.0" stroke-opacity="0.62" />
                <path d="M 642 762 C 678 774, 718 778, 756 770" stroke-width="1.0" stroke-opacity="0.62" />
                <path d="M 642 772 C 678 784, 718 788, 756 780" stroke-width="1.0" stroke-opacity="0.62" />
                <path d="M 642 782 C 678 794, 718 798, 756 790" stroke-width="1.0" stroke-opacity="0.62" />
            </g>

            <!-- Right-side musical notes along the diagonal gold staff -->
            <g fill="#6a5028" stroke="#6a5028" stroke-linecap="round">
                <ellipse cx="678" cy="462" rx="6.2" ry="4.4" transform="rotate(-35 678 462)" stroke="none" />
                <ellipse cx="655" cy="492" rx="6.2" ry="4.4" transform="rotate(-35 655 492)" stroke="none" />
                <path d="M 683 459 L 664 434 M 660 489 L 641 464" stroke-width="1.8" />
                <path d="M 664 434 L 641 464" stroke-width="3.6" />

                <!-- Floating small treble swirl near lower end of diagonal ribbon -->
                <path d="M 612 608 C 602 602, 606 588, 616 592 C 625 596, 622 612, 610 618" fill="none" stroke-width="2" />
                <circle cx="622" cy="576" r="4.5" stroke="none" opacity="0.75" />

                <!-- Lower-right note -->
                <ellipse cx="696" cy="774" rx="5.8" ry="4" transform="rotate(-15 696 774)" stroke="none" />
                <path d="M 701 772 L 701 746 C 708 750, 711 756, 709 762" fill="none" stroke-width="1.7" />
            </g>

            <!-- ================= 4. TWINKLING ANTIQUE-GOLD STARS ================= -->
            <g fill="#b8924a">
                <path d="M 588 46 L 590.5 53 L 597.5 55.5 L 590.5 58 L 588 65 L 585.5 58 L 578.5 55.5 L 585.5 53 Z" opacity="0.88" />
                <path d="M 556 146 L 558 151 L 563 153 L 558 155 L 556 160 L 554 155 L 549 153 L 554 151 Z" opacity="0.78" />
                <path d="M 718 216 L 720.5 223 L 727.5 225.5 L 720.5 228 L 718 235 L 715.5 228 L 708.5 225.5 L 715.5 223 Z" opacity="0.85" />
                <path d="M 664 342 L 667 350 L 675 353 L 667 356 L 664 364 L 661 356 L 653 353 L 661 350 Z" opacity="0.9" />
                <path d="M 728 530 L 730 536 L 736 538 L 730 540 L 728 546 L 726 540 L 720 538 L 726 536 Z" opacity="0.8" />
                <path d="M 666 668 L 669 676 L 677 679 L 669 682 L 666 690 L 663 682 L 655 679 L 663 676 Z" opacity="0.85" />
                <path d="M 718 712 L 720 717 L 725 719 L 720 721 L 718 726 L 716 721 L 711 719 L 716 717 Z" opacity="0.75" />
            </g>

            <!-- ================= 5. BOTTOM-LEFT BOTANICAL SPRIGS ================= -->
            <g transform="translate(8, 822)">
                <path d="M 28 192 C 26 142, 40 94, 62 42" stroke="#9d835b" stroke-width="1.6" stroke-linecap="round" />
                <path d="M 34 156 C 12 142, 4 122, 6 104 C 22 114, 32 134, 34 156 Z" fill="url(#leafIndigo)" opacity="0.78" />
                <path d="M 40 120 C 18 104, 12 84, 18 66 C 32 78, 40 98, 40 120 Z" fill="url(#leafTaupe)" />
                <path d="M 52 84 C 36 68, 36 48, 48 34 C 56 48, 58 66, 52 84 Z" fill="url(#leafTaupe)" />
                <path d="M 46 138 C 68 124, 84 106, 92 86 C 74 96, 56 114, 46 138 Z" fill="url(#leafTaupe)" opacity="0.86" />
                <path d="M 36 174 C 60 162, 78 148, 90 130 C 70 138, 50 154, 36 174 Z" fill="url(#leafSage)" opacity="0.72" />
            </g>

            <!-- ================= 6. BOTTOM-RIGHT INDIGO & SAGE LEAF CLUSTER ================= -->
            <g transform="translate(572, 854)">
                <!-- Primary indigo fern/olive branch -->
                <path d="M 118 192 C 110 138, 118 82, 144 26" stroke="#1b314f" stroke-width="2" stroke-linecap="round" />
                <path d="M 114 158 C 82 142, 60 116, 48 88 C 76 98, 100 124, 114 158 Z" fill="url(#leafIndigo)" />
                <path d="M 116 122 C 88 102, 74 74, 72 46 C 94 64, 108 92, 116 122 Z" fill="url(#leafIndigo)" />
                <path d="M 126 84 C 108 62, 106 34, 118 10 C 128 32, 132 58, 126 84 Z" fill="url(#leafIndigo)" opacity="0.88" />
                <path d="M 124 140 C 148 118, 166 94, 174 66 C 152 82, 134 108, 124 140 Z" fill="url(#leafTaupe)" />
                <path d="M 132 100 C 154 78, 168 54, 172 30 C 152 46, 138 72, 132 100 Z" fill="url(#leafTaupe)" opacity="0.86" />

                <!-- Secondary seafoam/teal foliage tucking toward bottom-center -->
                <path d="M 78 196 C 58 172, 34 154, 6 144" stroke="#366c6c" stroke-width="1.5" stroke-linecap="round" />
                <path d="M 52 174 C 34 156, 26 138, 30 122 C 44 134, 52 152, 52 174 Z" fill="url(#leafSage)" />
                <path d="M 28 158 C 12 148, 2 134, 2 118 C 16 126, 26 140, 28 158 Z" fill="url(#leafSage)" opacity="0.82" />
            </g>

            <!-- ================= 7. BOTTOM SWEEPING MUSICAL STAFF & TREBLE CLEF ================= -->
            <g stroke="#1b2b40" stroke-linecap="round">
                <path d="M -8 982 C 110 936, 255 944, 388 1026" stroke-width="1.35" stroke-opacity="0.82" />
                <path d="M -8 993 C 110 947, 255 955, 380 1037" stroke-width="1.15" stroke-opacity="0.76" />
                <path d="M -8 1004 C 110 958, 255 966, 372 1048" stroke-width="1.15" stroke-opacity="0.74" />
                <path d="M -8 1015 C 110 969, 255 977, 364 1059" stroke-width="1.15" stroke-opacity="0.7" />
                <path d="M -8 1026 C 110 980, 255 988, 356 1070" stroke-width="1.25" stroke-opacity="0.68" />
            </g>

            <!-- Bottom-left Treble Clef & Flowing Notes -->
            <g transform="translate(8, 950) scale(0.84)" fill="#132133" stroke="#132133">
                <path
                    d="M 30 96 C 16 96, 8 86, 10 73 C 12 58, 26 50, 34 38 C 42 26, 40 10, 31 6 C 24 4, 21 15, 22 28 L 28 104 C 29 114, 22 121, 14 119 C 8 117, 6 110, 11 106"
                    fill="none" stroke-width="3.4" stroke-linecap="round"
                />
                <path d="M 30 96 C 44 95, 49 80, 41 70 C 34 62, 21 66, 20 77 C 19 85, 26 89, 32 86" fill="none" stroke-width="3.1" stroke-linecap="round" />
                <circle cx="13" cy="110" r="3.6" stroke="none" />
            </g>

            <g fill="#162436" stroke="#162436" stroke-linecap="round">
                <!-- Beamed trio across bottom arch -->
                <ellipse cx="102" cy="988" rx="6.6" ry="4.6" transform="rotate(-18 102 988)" stroke="none" />
                <ellipse cx="132" cy="978" rx="6.6" ry="4.6" transform="rotate(-18 132 978)" stroke="none" />
                <ellipse cx="164" cy="974" rx="6.6" ry="4.6" transform="rotate(-12 164 974)" stroke="none" />
                <path d="M 108 986 L 108 952 M 138 976 L 138 944 M 170 972 L 170 940" stroke-width="2" />
                <path d="M 108 952 L 170 940" stroke-width="4" />

                <!-- Quarter & eighth notes curving down toward right -->
                <ellipse cx="222" cy="976" rx="6.5" ry="4.6" transform="rotate(-15 222 976)" stroke="none" />
                <path d="M 228 974 L 228 942" stroke-width="2" />

                <ellipse cx="268" cy="990" rx="6.5" ry="4.6" transform="rotate(-15 268 990)" stroke="none" />
                <ellipse cx="298" cy="1004" rx="6.5" ry="4.6" transform="rotate(-15 298 1004)" stroke="none" />
                <path d="M 274 988 L 274 956 M 304 1002 L 304 970" stroke-width="2" />
                <path d="M 274 956 L 304 970" stroke-width="3.8" />
                <path d="M 274 964 L 304 978" stroke-width="2.2" />

                <!-- Decorative musical ink dots beneath bottom staff -->
                <circle cx="96" cy="1014" r="2.6" stroke="none" opacity="0.7" />
                <circle cx="118" cy="1008" r="2" stroke="none" opacity="0.6" />
                <circle cx="144" cy="1002" r="2.8" stroke="none" opacity="0.7" />
                <circle cx="168" cy="1006" r="1.9" stroke="none" opacity="0.55" />
                <circle cx="194" cy="1012" r="2.4" stroke="none" opacity="0.65" />
                <circle cx="242" cy="1016" r="2.2" stroke="none" opacity="0.6" />
            </g>

            <!-- ================= 8. SIGNATURE CENTER BOTTOM BOTANICAL TWIG ================= -->
            <g transform="translate(322, 916)" stroke="#a88c5e" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" opacity="0.88">
                <path d="M 4 14 H 102" />
                <path d="M 18 14 C 16 8, 10 6, 6 7 C 10 10, 14 12, 18 14 Z" fill="#b89862" fill-opacity="0.22" />
                <path d="M 18 14 C 16 20, 10 22, 6 21 C 10 18, 14 16, 18 14 Z" fill="#b89862" fill-opacity="0.22" />
                <path d="M 32 14 C 30 7, 24 5, 19 6 C 24 9, 28 12, 32 14 Z" fill="#b89862" fill-opacity="0.25" />
                <path d="M 32 14 C 30 21, 24 23, 19 22 C 24 19, 28 16, 32 14 Z" fill="#b89862" fill-opacity="0.25" />
                <path d="M 45 14 C 43 8, 38 6, 34 7 C 38 10, 42 12, 45 14 Z" fill="#b89862" fill-opacity="0.24" />
                <path d="M 45 14 C 43 20, 38 22, 34 21 C 38 18, 42 16, 45 14 Z" fill="#b89862" fill-opacity="0.24" />
                <!-- Mirrored right half -->
                <path d="M 61 14 C 63 8, 68 6, 72 7 C 68 10, 64 12, 61 14 Z" fill="#b89862" fill-opacity="0.24" />
                <path d="M 61 14 C 63 20, 68 22, 72 21 C 68 18, 64 16, 61 14 Z" fill="#b89862" fill-opacity="0.24" />
                <path d="M 74 14 C 76 7, 82 5, 87 6 C 82 9, 78 12, 74 14 Z" fill="#b89862" fill-opacity="0.25" />
                <path d="M 74 14 C 76 21, 82 23, 87 22 C 82 19, 78 16, 74 14 Z" fill="#b89862" fill-opacity="0.25" />
                <path d="M 88 14 C 90 8, 96 6, 100 7 C 96 10, 92 12, 88 14 Z" fill="#b89862" fill-opacity="0.22" />
                <path d="M 88 14 C 90 20, 96 22, 100 21 C 96 18, 92 16, 88 14 Z" fill="#b89862" fill-opacity="0.22" />
            </g>
        </svg>
    </div>
</template>

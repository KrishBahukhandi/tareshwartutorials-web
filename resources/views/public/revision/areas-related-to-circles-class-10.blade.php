@section('outline')
    <ol>
        <li><a href="#section-1">Arc length and sector area</a></li>
        <li><a href="#section-2">Segments and chords</a></li>
        <li><a href="#section-3">Combine circular figures</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Arc length and sector area</h2>
    <p>A sector is bounded by two radii and the arc between them. If the radius is r and the central angle is θ degrees, it covers θ/360 of the full circle. The arc length is <strong>(θ/360) × 2πr</strong>, and the area is <strong>(θ/360) × πr²</strong>.</p><p>For r = 12 cm and θ = 75°, the arc length is 5π cm and the sector area is 30π cm². The perimeter of the sector includes both radii, so it is (24 + 5π) cm. Use linear units for lengths and square units for areas.</p>
</section>

<section id="section-2">
    <h2>Segments and chords</h2>
    <p>A segment is bounded by a chord and its arc. For a minor segment, draw both radii to the endpoints of the chord. Subtract the enclosed isosceles triangle’s area from the minor sector’s area. For the major segment, subtract the minor segment’s area from the entire circle area.</p><p><strong>Worked example.</strong> For r = 10 cm and θ = 90°, the sector area is 25π cm². The radii form perpendicular legs of a right triangle with area 50 cm². The minor segment area is (25π − 50) cm². The chord length is 10√2 cm, so the minor segment perimeter is (5π + 10√2) cm.</p><p>At 60°, the triangle is equilateral with area √3r²/4. At 120°, the altitude splits the isosceles triangle into two right triangles. Half the chord is r√3/2 and the altitude is r/2, giving area √3r²/4 again.</p>
</section>

<section id="section-3">
    <h2>Combine circular figures</h2>
    <p>Decompose the picture and keep track of which parts are counted. For a ring with outer radius 9 cm and inner radius 5 cm, area = π(9² − 5²) = 56π cm². The boundary includes the two circumferences, so the total boundary length is 2π(9 + 5) = 28π cm.</p><p>For a semicircular lawn of radius 7 m, the curved edge has length 7π m. Its full fence also crosses the 14 m diameter, so its total length is (7π + 14) m. Replace π by 22/7 or 3.14 only if instructed, or give the exact result first.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>Find the area and perimeter of a 120° sector of radius 6 cm.</li><li>Find the minor segment area for radius 8 cm and central angle 60°.</li><li>A wheel of radius 35 cm makes 20 full rotations without slipping. How far does it travel, using π = 22/7?</li></ol><p><strong>Answers.</strong> (1) Area = 12π cm². Arc length = 4π cm, so perimeter = (12 + 4π) cm. (2) Sector area = 32π/3 cm², and subtract the equilateral triangle’s 16√3 cm². (3) Each revolution covers 2π × 35 = 220 cm, so 20 cover 4,400 cm = 44 m.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim

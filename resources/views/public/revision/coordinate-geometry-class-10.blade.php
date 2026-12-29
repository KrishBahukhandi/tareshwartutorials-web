@section('outline')
    <ol>
        <li><a href="#section-1">Coordinates and distance</a></li>
        <li><a href="#section-2">Classify figures from coordinates</a></li>
        <li><a href="#section-3">Internal division and midpoint</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Coordinates and distance</h2>
    <p>A point (x, y) records a horizontal displacement x and a vertical displacement y from the origin. The horizontal and vertical differences between P(x₁, y₁) and Q(x₂, y₂) form the legs of a right triangle whose hypotenuse is PQ.</p><p>By Pythagoras, <strong>PQ = √[(x₂ − x₁)² + (y₂ − y₁)²]</strong>. The squares remove any sign change if you swap the order of the points. From P(−4, 2) to Q(2, −6), the differences are 6 and −8, so PQ = √(36 + 64) = 10.</p>
</section>

<section id="section-2">
    <h2>Classify figures from coordinates</h2>
    <p>Using squared distances can save time when comparing lengths. For A(0, 0), B(5, 0) and C(5, 12), the squared lengths AB², BC² and AC² are 25, 144 and 169. Since 25 + 144 = 169, the triangle is right-angled at B. The right angle is opposite the longest side, AC.</p><p>To show a point is equidistant from two fixed points, set the squared distances equal. For example, if (x, 3) is equidistant from (−1, 3) and (7, 3), then (x + 1)² = (x − 7)², giving x = 3.</p>
</section>

<section id="section-3">
    <h2>Internal division and midpoint</h2>
    <p>If P divides A(x₁, y₁) and B(x₂, y₂) internally in ratio AP:PB = m:n, then P lies a fraction m/(m+n) of the way from A to B. Apply this to each coordinate to obtain <strong>P = ((nx₁ + mx₂)/(m+n), (ny₁ + my₂)/(m+n))</strong>. The weight on B is m, the length of the part from A relative to the chosen units.</p><p><strong>Worked example.</strong> Divide A(−3, 7) to B(12, −3) in ratio 2:3. Move 2/5 of (15, −10) from A to obtain (3, 3). The midpoint is the special case m = n, so its coordinates are the averages of the endpoints.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>Find the distance between (−2, −1) and (6, 5).</li><li>Find the point that divides (1, 4) to (11, −1) in ratio 3:2.</li><li>The midpoint of A(−4, 5) and B is M(2, 3). Find B.</li></ol><p><strong>Answers.</strong> (1) √(8² + 6²) = 10. (2) Move 3/5 of (10, −5) from (1, 4) to get (7, 1). (3) With B = (x, y), solve (−4 + x)/2 = 2 and (5 + y)/2 = 3. Hence B = (8, 1).</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim

@section('outline')
    <ol>
        <li><a href="#section-1">Degrees and zeros</a></li>
        <li><a href="#section-2">Reading zeros from a graph</a></li>
        <li><a href="#section-3">Zeros and coefficients</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Degrees and zeros</h2>
    <p>A polynomial in x is a finite sum of constant multiples of nonnegative integer powers of x. For p(x) = 4x³ − 2x + 6, the degree is 3, the coefficient of x² is zero, and the constant term is 6.</p><p>A zero is a value of x that makes p(x) equal to 0. For p(x) = 3x − 12, p(4) = 0, so 4 is its only zero. A nonzero polynomial of degree n has at most n distinct real zeros. A nonzero constant has none, while the zero polynomial vanishes everywhere.</p>
</section>

<section id="section-2">
    <h2>Reading zeros from a graph</h2>
    <p>On the graph of y = p(x), each zero corresponds to an x-intercept. Record the x-coordinate. For y = (x − 2)², the curve touches the axis at (2, 0), so it has one distinct zero, a repeated root. For y = (x − 2)² + 3 the entire curve lies above the x-axis, so there are no real zeros.</p><p><strong>Worked example.</strong> The graph of y = x² − 2x − 8 crosses at (−2, 0) and (4, 0). Factoring confirms x² − 2x − 8 = (x + 2)(x − 4). The y-intercept is (0, −8), given by p(0), and does not identify a zero.</p>
</section>

<section id="section-3">
    <h2>Zeros and coefficients</h2>
    <p>If α and β are the zeros of ax² + bx + c, with a ≠ 0, then p(x) = a(x − α)(x − β). Expanding and comparing coefficients gives <strong>α + β = −b/a</strong> and <strong>αβ = c/a</strong>.</p><p>For 2x² + x − 6 = (2x − 3)(x + 2), the zeros are 3/2 and −2. Their sum is −1/2 and their product is −3, consistent with the formulas.</p><p>Conversely, any quadratic with sum S and product P for its zeros is a nonzero multiple of x² − Sx + P. If S = 7/2 and P = 3/2, multiply by 2 to obtain 2x² − 7x + 3. Since (2x − 1)(x − 3) has roots 1/2 and 3, both conditions are satisfied.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>Find the zeros of 3x² + 5x − 2 and verify their sum and product.</li><li>Construct a monic quadratic with zeros −4 and 5.</li><li>What does a parabola that touches the x-axis at x = −3 tell you about its zeros?</li></ol><p><strong>Answers.</strong> (1) (3x − 1)(x + 2), so the zeros are 1/3 and −2. Sum −5/3, product −2/3. (2) (x + 4)(x − 5) = x² − x − 20. (3) It has a repeated zero at −3, so it has one distinct real zero.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim

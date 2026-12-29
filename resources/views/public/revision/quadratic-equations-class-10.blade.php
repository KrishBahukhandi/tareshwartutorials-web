@section('outline')
    <ol>
        <li><a href="#section-1">Recognise a quadratic equation</a></li>
        <li><a href="#section-2">Factorise when you can</a></li>
        <li><a href="#section-3">Formula and discriminant</a></li>
        <li><a href="#section-4">Use roots that fit the problem</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Recognise a quadratic equation</h2>
    <p>First bring all terms to one side and simplify. A quadratic equation then has form ax² + bx + c = 0 with a ≠ 0. The coefficient b or c can be zero. For example, 2(x − 1)² = x² + 1 expands to x² − 4x + 1 = 0. By contrast, (x + 1)² = x² + 9 simplifies to 2x = 8, which is linear.</p><p>A root is a value that makes the equation true. To check a root, substitute it into the original equation.</p>
</section>

<section id="section-2">
    <h2>Factorise when you can</h2>
    <p>For 3x² + 2x − 8 = 0, split 2x into 6x − 4x. The coefficients 6 and −4 add to 2 and multiply to 3 × (−8) = −24. Grouping gives 3x(x + 2) − 4(x + 2) = (x + 2)(3x − 4). A product vanishes if at least one factor vanishes, so x = −2 or x = 4/3.</p><p class="takeaway"><strong>Keep the zero root.</strong> In x² − 5x = 0, factor x(x − 5) = 0. Dividing by x would hide x = 0. The two roots are 0 and 5.</p>
</section>

<section id="section-3">
    <h2>Formula and discriminant</h2>
    <p>For any quadratic, multiply by 4a and rearrange to obtain (2ax + b)² = b² − 4ac. Let D = b² − 4ac. When D ≥ 0, the roots are <strong>x = (−b ± √D)/(2a)</strong>.</p><table><thead><tr><th>D</th><th>Real roots</th></tr></thead><tbody><tr><td>Positive</td><td>Two distinct roots</td></tr><tr><td>Zero</td><td>One repeated root</td></tr><tr><td>Negative</td><td>No real roots</td></tr></tbody></table><p>For 2x² − 4x − 3 = 0, D = 16 + 24 = 40. Thus x = (4 ± 2√10)/4 = 1 ± √10/2. Keeping the radical preserves the exact result.</p>
</section>

<section id="section-4">
    <h2>Use roots that fit the problem</h2>
    <p>A rectangular mural is 3 m longer than it is wide and covers 28 m². Let the width be x metres. Then x(x + 3) = 28, so (x + 7)(x − 4) = 0. The roots are −7 and 4. Width must be positive, so the mural is 4 m wide and 7 m long. Check 4 × 7 = 28.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Solve 5x² − 20x = 0.</li><li>Determine k so that x² + 6x + k = 0 has a repeated root.</li><li>Two consecutive positive integers have product 90. Find them.</li></ol><p><strong>Answers.</strong> (1) 5x(x − 4) = 0 gives 0 and 4. (2) 36 − 4k = 0 gives k = 9. The repeated root is −3. (3) Let the numbers be n and n + 1. Then n² + n − 90 = (n + 10)(n − 9) = 0. The positive solution is n = 9, so the integers are 9 and 10.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim

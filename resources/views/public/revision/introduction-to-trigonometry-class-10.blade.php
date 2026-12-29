@section('outline')
    <ol>
        <li><a href="#section-1">Name the sides relative to the angle</a></li>
        <li><a href="#section-2">Values at special angles</a></li>
        <li><a href="#section-3">Identities</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Name the sides relative to the angle</h2>
    <p>In a right triangle, the hypotenuse is opposite the right angle and is always the longest side. For an acute angle θ, the opposite leg faces θ and the adjacent leg touches it. Choosing the other acute angle swaps the roles of the legs.</p><p><strong>Ratios.</strong> sin θ = opposite/hypotenuse, cos θ = adjacent/hypotenuse and tan θ = opposite/adjacent. The reciprocals are cosec θ = 1/sin θ, sec θ = 1/cos θ and cot θ = 1/tan θ whenever the denominator is nonzero. Triangles sharing θ and a right angle are similar by AA, so these ratios are the same at every scale.</p><p>If sin θ = 5/13 for an acute angle, take the opposite leg as 5 and the hypotenuse as 13. The adjacent leg is √(13² − 5²) = 12. Thus cos θ = 12/13, tan θ = 5/12, sec θ = 13/12, cosec θ = 13/5 and cot θ = 12/5.</p>
</section>

<section id="section-2">
    <h2>Values at special angles</h2>
    <table><thead><tr><th>Ratio</th><th>0°</th><th>30°</th><th>45°</th><th>60°</th><th>90°</th></tr></thead><tbody><tr><th>sin</th><td>0</td><td>1/2</td><td>1/√2</td><td>√3/2</td><td>1</td></tr><tr><th>cos</th><td>1</td><td>√3/2</td><td>1/√2</td><td>1/2</td><td>0</td></tr><tr><th>tan</th><td>0</td><td>1/√3</td><td>1</td><td>√3</td><td>Undefined</td></tr><tr><th>cosec</th><td>Undefined</td><td>2</td><td>√2</td><td>2/√3</td><td>1</td></tr><tr><th>sec</th><td>1</td><td>2/√3</td><td>√2</td><td>2</td><td>Undefined</td></tr><tr><th>cot</th><td>Undefined</td><td>√3</td><td>1</td><td>1/√3</td><td>0</td></tr></tbody></table><p>For 45°, take legs 1 and 1 and hypotenuse √2. Halving an equilateral triangle of side 2 gives a 30°–60°–90° triangle with legs 1 and √3. At the end angles, picture a point on the unit circle. At 0° its coordinates (cos θ, sin θ) are (1, 0), and at 90° they are (0, 1). A zero denominator makes a ratio undefined.</p>
</section>

<section id="section-3">
    <h2>Identities</h2>
    <p>Divide opposite² + adjacent² = hypotenuse² by hypotenuse² to obtain <strong>sin²θ + cos²θ = 1</strong>. Dividing this identity by cos²θ gives 1 + tan²θ = sec²θ when cos θ ≠ 0. Dividing by sin²θ gives 1 + cot²θ = cosec²θ when sin θ ≠ 0.</p><p><strong>Worked example.</strong> For an acute angle, (1 − cos²θ)/cos²θ = sin²θ/cos²θ = tan²θ. When proving an identity, transform one side until it matches the other, keeping nonzero denominators in view.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>If tan θ = 8/15 for acute θ, find sin θ and sec θ.</li><li>Evaluate sin²30° + cos²60° + tan²45°.</li><li>Simplify sin²θ(1 + cot²θ) for an acute angle.</li></ol><p><strong>Answers.</strong> (1) Opposite 8 and adjacent 15 give hypotenuse 17, so sin θ = 8/17 and sec θ = 17/15. (2) 1/4 + 1/4 + 1 = 3/2. (3) Replace the parentheses with cosec²θ. Then sin²θ × 1/sin²θ = 1.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim

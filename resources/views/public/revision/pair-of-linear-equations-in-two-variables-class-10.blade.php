@section('outline')
    <ol>
        <li><a href="#section-1">Two lines and their common solution</a></li>
        <li><a href="#section-2">How many solutions?</a></li>
        <li><a href="#section-3">Substitution and elimination</a></li>
        <li><a href="#section-4">Build equations from a situation</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Two lines and their common solution</h2>
    <p>A linear equation in two variables has the form ax + by + c = 0, where a and b cannot both be zero. Its graph is a straight line. A solution of a pair is an ordered pair (x, y) lying on both lines.</p><p>Plot x + y = 4 using (0, 4) and (4, 0). Plot y = x using (0, 0) and (3, 3). The lines meet at (2, 2), which satisfies both equations. A graph gives a useful check, but algebra is better for finding exact values when the intersection has fractional coordinates.</p>
</section>

<section id="section-2">
    <h2>How many solutions?</h2>
    <table><thead><tr><th>Lines</th><th>Solutions</th><th>Example</th></tr></thead><tbody><tr><td>Intersecting</td><td>Exactly one</td><td>x + y = 6 and x − y = 2</td></tr><tr><td>Parallel and distinct</td><td>None</td><td>x + y = 6 and 2x + 2y = 9</td></tr><tr><td>Coincident</td><td>Infinitely many</td><td>x + y = 6 and 2x + 2y = 12</td></tr></tbody></table><p>For equations in the same standard form a₁x + b₁y + c₁ = 0 and a₂x + b₂y + c₂ = 0, compare a₁/a₂ and b₁/b₂ when defined. Unequal ratios indicate one solution. Equal coefficient ratios but a different constant ratio indicate no solution. If all three are equal, the equations describe the same line. When a denominator is zero, compare proportionality directly. In particular, a₁b₂ ≠ a₂b₁ guarantees one solution.</p>
</section>

<section id="section-3">
    <h2>Substitution and elimination</h2>
    <p><strong>Substitution.</strong> Solve y = 2x − 1 and 3x + 2y = 19. Replace y with 2x − 1: 3x + 4x − 2 = 19. Then x = 3 and y = 5. Check both original equations.</p><p><strong>Elimination.</strong> Solve 3x + 2y = 17 and x + 2y = 9. Subtract the second equation from the first. This gives 2x = 8, so x = 4. Then y = 5/2. When coefficients differ, multiply an entire equation by a suitable constant before adding or subtracting.</p>
</section>

<section id="section-4">
    <h2>Build equations from a situation</h2>
    <p>A shop sells 4 notebooks and 3 pens for ₹126, and 2 notebooks and 3 pens for ₹78. Let n be the price of one notebook and p the price of one pen. The equations are 4n + 3p = 126 and 2n + 3p = 78. Subtracting gives 2n = 48, so n = ₹24. The second equation gives 3p = ₹30, so p = ₹10. Verify both totals and state the prices with units.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Solve 2x + 3y = 16 and 3x − y = 2.</li><li>For what value of k does kx + 4y = 10 describe the same line as 3x + 2y = 5?</li><li>Do the equations x = 4 and x = −1 have a solution?</li></ol><p><strong>Answers.</strong> (1) y = 3x − 2. Substitute to get 11x = 22, so (x, y) = (2, 4). (2) Doubling the second equation gives 6x + 4y = 10, so k = 6. (3) No. The equations are distinct vertical lines.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim

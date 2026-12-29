@section('outline')
    <ol>
        <li><a href="#section-1">Lines, slopes and angles</a></li>
        <li><a href="#section-2">From circles to conics</a></li>
        <li><a href="#section-3">Three-dimensional geometry</a></li>
        <li><a href="#section-4">Vectors and lines in three dimensions</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI foundation · Coordinate Geometry reviews lines and conics. The spatial line section connects this topic to the Class XII Vectors and Three-Dimensional Geometry unit.</p>

@verbatim
<section id="section-1">
    <h2>Lines, slopes and angles</h2>
    <p>A nonvertical line through (x₁,y₁) and (x₂,y₂) has slope m = (y₂−y₁)/(x₂−x₁). Point–slope form is y−y₁ = m(x−x₁). Slope–intercept form is y = mx + c. A line with nonzero intercepts a and b can be written x/a + y/b = 1. A vertical line is x = constant and has undefined slope.</p><p>Nonvertical parallel lines have equal slopes. Two with finite slopes are perpendicular when m₁m₂ = −1. If the denominator is nonzero, the acute angle θ between them satisfies tan θ = |(m₂−m₁)/(1 + m₁m₂)|. The distance from (x₀,y₀) to Ax + By + C = 0 is |Ax₀+By₀+C|/√(A²+B²). The denominator is the magnitude of the normal vector (A,B).</p><p><strong>Example.</strong> The line through (2,−1) with slope 3 is y + 1 = 3(x − 2), or 3x − y − 7 = 0. Its distance from the origin is 7/√10.</p>
</section>

<section id="section-2">
    <h2>From circles to conics</h2>
    <p>A circle with centre (h,k) and radius r satisfies (x−h)² + (y−k)² = r². Complete squares to recover a centre and radius from expanded form. For x² + y² − 4x + 6y − 12 = 0, the equation becomes (x−2)² + (y+3)² = 25. The centre is (2,−3) and radius is 5.</p><p>Conics arise from slicing a double cone by a plane. Degenerate intersections may give a point, a line or a pair of intersecting lines. For the standard horizontal forms, use the following checks.</p><table><thead><tr><th>Conic</th><th>Standard equation</th><th>Key property</th></tr></thead><tbody><tr><td>Parabola</td><td>y² = 4ax, a &gt; 0</td><td>Focus (a,0) and directrix x = −a</td></tr><tr><td>Ellipse</td><td>x²/a² + y²/b² = 1, a &gt; b &gt; 0</td><td>Foci (±c,0), c² = a²−b²</td></tr><tr><td>Hyperbola</td><td>x²/a² − y²/b² = 1</td><td>Foci (±c,0), c² = a²+b²</td></tr></tbody></table><p>On a parabola the two distances to the focus and directrix are equal. On an ellipse the sum of distances to two foci is fixed. On a hyperbola the absolute difference is fixed.</p>
</section>

<section id="section-3">
    <h2>Three-dimensional geometry</h2>
    <p>A point (x,y,z) gives signed displacements along three perpendicular axes. The xy-plane has z = 0, the yz-plane x = 0 and the zx-plane y = 0. Successive application of Pythagoras gives √[(x₂−x₁)² + (y₂−y₁)² + (z₂−z₁)²] as the distance between two points.</p><p><strong>Example.</strong> Between (1,2,−1) and (4,−2,1), the displacement is (3,−4,2) and distance √(9+16+4) = √29.</p>
</section>

<section id="section-4">
    <h2>Vectors and lines in three dimensions</h2>
    <p>A spatial line through point A with nonzero direction d can be written r = A + t d. The dot product tells you about angles, and the cross product magnitude is the area of the parallelogram spanned by its vectors. Direction ratios can be rescaled without changing the line.</p><p><strong>Worked example.</strong> Let A = (1, 0, 2), B = (3, 2, 1). Direction AB = (2, 2, −1), of length 3. The line is (x, y, z) = (1 + 2t, 2t, 2 − t). At t = 1 it passes through B. Its direction cosines are 2/3, 2/3, −1/3. Their squares sum to 1.</p><p><strong>Skew lines.</strong> Two nonparallel lines in space can fail to meet. Solve the parameter equations and check all three coordinates; agreeing on two is insufficient. For skew lines with directions d₁, d₂, project the displacement between points on them onto the unit vector in direction d₁ × d₂ to obtain the magnitude of their shortest separation.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Find the line through (−1,2) and (2,8).</li><li>Find the focus and directrix of y² = 12x.</li><li>Find the foci of x²/25 + y²/9 = 1.</li><li>Find the distance between (0,−1,2) and (2,2,8).</li></ol><p><strong>Answers.</strong> (1) Slope 2 and equation y = 2x + 4. (2) (3,0) and x = −3. (3) (±4,0). (4) √(4+9+36) = 7.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Maths_SecP2_2026-27.pdf">CBSE Maths curriculum, 2026–27</a></p>
</section>

@endverbatim

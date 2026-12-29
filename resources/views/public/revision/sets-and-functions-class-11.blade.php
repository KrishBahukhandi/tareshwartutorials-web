@section('outline')
    <ol>
        <li><a href="#section-1">Sets and set operations</a></li>
        <li><a href="#section-2">Relations, functions and graphs</a></li>
        <li><a href="#section-3">Angles, graphs and identities</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI Mathematics (041) Unit I covers sets, relations, functions and trigonometric functions.</p>

@verbatim
<section id="section-1">
    <h2>Sets and set operations</h2>
    <p>A set is an unordered collection of distinct objects. Write a finite set by listing its members or by describing a property. For example {−2, −1, 0, 1, 2} = {x ∈ ℤ : |x| ≤ 2}. Write x ∈ A for membership and A ⊆ B when every member of A belongs to B. The empty set ∅ is a subset of every set. The interval [−2, 2] in ℝ contains infinitely many points, unlike the example defined over integers.</p><p>A ∪ B contains elements of either set. A ∩ B contains elements common to both. A ∖ B keeps only elements of A outside B. Relative to universe U, A<sup>c</sup> = U ∖ A. De Morgan’s laws give (A ∪ B)<sup>c</sup> = A<sup>c</sup> ∩ B<sup>c</sup> and (A ∩ B)<sup>c</sup> = A<sup>c</sup> ∪ B<sup>c</sup>. Check the first by noting that being outside the union means being outside each set.</p>
</section>

<section id="section-2">
    <h2>Relations, functions and graphs</h2>
    <p>The Cartesian product A × B consists of ordered pairs (a,b). A relation from A to B is any subset of that product. A function assigns exactly one output in its codomain to every input in its domain. The range is the set of outputs attained. Two different inputs can have the same output. For f(x) = x² on ℝ, both 2 and −2 map to 4, and the range is [0,∞).</p><p>To find domains, restrict square-root inputs to nonnegative values, denominators to nonzero values and logarithm arguments to positive values. For f(x) = √(x − 1)/(x − 3), the domain is [1,3) ∪ (3,∞). Pointwise sums, differences and products need both functions defined; a quotient additionally requires a nonzero divisor.</p><p>Useful graph landmarks include the vertex of |x| at (0,0), horizontal steps of the floor function ⌊x⌋, and the x-intercept (1,0) of a logarithm. For base a &gt; 1, a<sup>x</sup> increases with range (0,∞); log<sub>a</sub>x increases with domain (0,∞). The graph of the sign function takes values −1, 0 and 1 according as x is negative, zero or positive.</p>
</section>

<section id="section-3">
    <h2>Angles, graphs and identities</h2>
    <p>Use 180° = π radians. On the unit circle, cos θ is the horizontal coordinate and sin θ the vertical coordinate. Their ranges are [−1,1] and they repeat after 2π. tan θ = sin θ/cos θ repeats after π, with vertical asymptotes where cos θ = 0. Signs can be read from coordinates in each quadrant.</p><p>sin²θ + cos²θ = 1 follows from the unit-circle equation. Addition identities include sin(a+b) = sin a cos b + cos a sin b and cos(a+b) = cos a cos b − sin a sin b. Setting b = a gives sin 2a = 2 sin a cos a and cos 2a = 1 − 2 sin²a. Starting with sin(2a+a) gives sin 3a = 3 sin a − 4 sin³a. Adding sin(a+b) and sin(a−b) yields 2 sin a cos b, a basis for sum-to-product transformations.</p><p><strong>Worked example.</strong> sin 75° = sin(45° + 30°) = (√6 + √2)/4.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>For A = {1,2,3} and B = {3,4}, compute A ∩ B and A ∖ B.</li><li>Give the domain of log₂(5 − x).</li><li>Convert 210° to radians and find its sine and cosine.</li><li>Find tan 75°.</li></ol><p><strong>Answers.</strong> (1) {3} and {1,2}. (2) x &lt; 5. (3) 7π/6, −1/2 and −√3/2. (4) tan(45° + 30°) = (1 + 1/√3)/(1 − 1/√3) = 2 + √3.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Maths_SecP2_2026-27.pdf">CBSE Maths curriculum, 2026–27</a></p>
</section>

@endverbatim

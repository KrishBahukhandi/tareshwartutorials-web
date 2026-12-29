@section('outline')
    <ol>
        <li><a href="#section-1">Limits and removable gaps</a></li>
        <li><a href="#section-2">First principles and tangent slopes</a></li>
        <li><a href="#section-3">Rules and common traps</a></li>
        <li><a href="#section-4">From limits to Class XII calculus</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Mathematics (041) · Calculus. Limits and first principles are revised before continuity, differentiation, optimisation, integration and differential equations.</p>

@verbatim
<section id="section-1">
    <h2>Limits and removable gaps</h2>
    <p>The limit of f(x) as x approaches a describes the value f(x) tends towards for nearby x. The value at a can be different or undefined. A two-sided limit exists if left-hand and right-hand limits both exist and agree. For continuous functions, substitute the approach value. With 0/0, use algebra to simplify before taking the limit.</p><p><strong>Example.</strong> As x → 3, (x²−9)/(x−3) = x+3 for x ≠ 3, so the limit is 6. For (√(x+4)−2)/x as x → 0, multiply by the conjugate and simplify to 1/(√(x+4)+2), giving 1/4. For trigonometric limits expressed in radians, sin x/x → 1 as x → 0. Thus sin(4x)/x → 4. The related limit (1−cos x)/x² → 1/2 follows from 1−cos x = 2 sin²(x/2).</p><p>For the natural exponential and logarithm, (e<sup>x</sup>−1)/x → 1 and ln(1+x)/x → 1 as x → 0. A jump in behaviour, such as x/|x| near 0, gives different one-sided values and no two-sided limit.</p>
</section>

<section id="section-2">
    <h2>First principles and tangent slopes</h2>
    <p>The derivative f′(a) is lim<sub>h→0</sub>[f(a+h) − f(a)]/h, if it exists. The quotient is the slope of a secant and its limit is the slope of the tangent. For a position function s(t), its derivative is instantaneous velocity.</p><p><strong>Worked example.</strong> With f(x) = x² + 3x, the quotient equals [(x+h)² + 3(x+h) − x² − 3x]/h = 2x + h + 3. Therefore f′(x) = 2x + 3. At x = 2, the point is (2,10) and the tangent is y − 10 = 7(x − 2).</p>
</section>

<section id="section-3">
    <h2>Rules and common traps</h2>
    <p>Differentiate constants to zero and x<sup>n</sup> to nx<sup>n−1</sup> for positive integral powers. Sum and difference rules operate term by term. With angles in radians, d(sin x)/dx = cos x and d(cos x)/dx = −sin x. The product rule gives (uv)′ = u′v + uv′. The quotient rule gives (u/v)′ = (u′v − uv′)/v² where v ≠ 0.</p><p>For y = x² sin x, y′ = 2x sin x + x² cos x. For y = (x+1)/(x−1), y′ = −2/(x−1)² for x ≠ 1. An endpoint or a sharp corner deserves separate attention. For |x| at zero, left and right slopes are −1 and +1, so there is no derivative there even though the function is continuous.</p>
</section>

<section id="section-4">
    <h2>From limits to Class XII calculus</h2>
    <p>Continuity at x = a requires the left and right limits to agree with f(a). Differentiability requires matching finite one-sided derivatives too. The function |x| is continuous at zero but has slopes −1 and +1 on the two sides. For implicit differentiation, differentiate both sides and include dy/dx when differentiating y terms.</p><p><strong>Optimisation.</strong> For a rectangle with perimeter 24, put width x and length 12 − x. Area A = 12x − x². Then A′ = 12 − 2x, so x = 6 is stationary and A″ = −2 makes it a maximum. The feasible interval is 0 ≤ x ≤ 12, and both boundaries give zero area. The maximum area is 36.</p><p><strong>Integration.</strong> For x ≥ 0, the area under y = 2x from 1 to 3 is [x²]₁³ = 8. A definite integral gives signed area; split the range if the curve crosses the axis. For dy/dx = 2xy, separate variables and integrate to obtain y = Ce^(x²) for nonzero solutions, with the zero solution covered by C = 0. Initial conditions determine C.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Find the limit of (x³−8)/(x−2) as x → 2.</li><li>Find the limit of sin(7x)/(2x) as x → 0.</li><li>Differentiate x³cos x.</li><li>Find the tangent to y = 4 − x² at x = −1.</li></ol><p><strong>Answers.</strong> (1) Factor to get x²+2x+4, which tends to 12. (2) 7/2. (3) 3x²cos x − x³sin x. (4) The point is (−1,3) and slope is 2, so y − 3 = 2(x+1).</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Maths_SecP2_2026-27.pdf">CBSE Maths curriculum, 2026–27</a></p>
</section>

@endverbatim

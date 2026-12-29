@section('outline')
    <ol>
        <li><a href="#section-1">Newton’s laws and the free-body diagram</a></li>
        <li><a href="#section-2">Friction and equilibrium</a></li>
        <li><a href="#section-3">Impulse, momentum and turning</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI Physics Unit III covers Newton&#x27;s laws, momentum, friction and the dynamics of circular motion.</p>

@verbatim
<section id="section-1">
    <h2>Newton’s laws and the free-body diagram</h2>
    <p>In an inertial frame, an object keeps its velocity when its net external force is zero. Newton’s second law is ΣF = dp/dt and becomes ΣF = ma for fixed mass. The direction of the net force determines the acceleration. The SI unit 1 N equals 1 kg·m/s².</p><p>Draw the body as a point or box. Show only forces on that body and label their sources, then choose axes. For ideal light strings and frictionless light pulleys, tension is the same along each string. Newton’s third-law pair acts on different bodies. The floor's normal force on a book and the book's normal force on the floor are a pair. The book's weight and its normal force are forces on the same body.</p>
</section>

<section id="section-2">
    <h2>Friction and equilibrium</h2>
    <p>Static friction adjusts up to μ<sub>s</sub>N, where N is the normal reaction. Kinetic friction typically has magnitude μ<sub>k</sub>N and opposes relative sliding. Rolling resistance can be much smaller than sliding friction, and lubrication can reduce contact resistance. Use ΣF = 0 along each axis for a body in translational equilibrium.</p><p><strong>Worked example.</strong> A 5 kg crate on a horizontal floor has μ<sub>s</sub> = 0.4 and μ<sub>k</sub> = 0.3. Take g = 10 m/s². With a 15 N horizontal pull, static friction is 15 N since μ<sub>s</sub>N = 20 N. A 25 N pull starts sliding. Friction becomes 15 N, leaving 10 N of net force and acceleration 2 m/s².</p>
</section>

<section id="section-3">
    <h2>Impulse, momentum and turning</h2>
    <p>Impulse is the area under the force–time graph and equals Δp. A 0.20 kg ball entering at +15 m/s and rebounding at −10 m/s receives impulse −5 N·s. If contact lasts 0.05 s, the average force is −100 N. For an isolated system, the opposite internal impulses cancel and total momentum is conserved.</p><p>Centripetal force is the inward net force mv²/r. On a level curve, horizontal static friction supplies it, giving v<sub>max</sub> = √(μ<sub>s</sub>rg). For an ideally banked, frictionless road with bank angle θ, the vertical component of the normal balances weight and its inward component turns the vehicle. Dividing gives tan θ = v²/(rg).</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>A 3 kg load hangs from a cable in a lift accelerating upward at 2 m/s². Find the tension for g = 10 m/s².</li><li>A 2 kg cart at 6 m/s sticks to a stationary 4 kg cart. Find their final speed.</li><li>On a level turn of radius 25 m, μ<sub>s</sub> = 0.4. Find the maximum speed for g = 10 m/s².</li></ol><p><strong>Answers.</strong> (1) T − 30 = 6, so T = 36 N. (2) Total momentum is 12 kg·m/s, so the final speed is 2 m/s. (3) √(0.4 × 25 × 10) = 10 m/s.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim

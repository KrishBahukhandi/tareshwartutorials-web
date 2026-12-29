@section('outline')
    <ol>
        <li><a href="#section-1">Work and the kinetic energy theorem</a></li>
        <li><a href="#section-2">Potential and mechanical energy</a></li>
        <li><a href="#section-3">Power and vertical circles</a></li>
        <li><a href="#section-4">Collisions</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI Physics Unit IV includes variable forces, mechanical energy, vertical circles and collisions.</p>

@verbatim
<section id="section-1">
    <h2>Work and the kinetic energy theorem</h2>
    <p>For a constant force and displacement, W = Fd cos θ. The force can do positive, negative or zero work depending on the angle. For motion along x under a variable force, W is the signed area under the F<sub>x</sub>–x graph. The net work changes the object's kinetic energy K = ½mv².</p><p><strong>Worked example.</strong> A net force rises linearly from 0 to 12 N while a 3 kg body moves 4 m from rest in the force direction. The area is ½ × 4 × 12 = 24 J. Thus ½ × 3v² = 24 and the final speed is 4 m/s.</p>
</section>

<section id="section-2">
    <h2>Potential and mechanical energy</h2>
    <p>A conservative force does the same work between fixed endpoints for every path, and its work is −ΔU. Near Earth’s surface U<sub>g</sub> = mgh relative to a chosen reference. A Hooke’s-law spring has force −kx and stored energy ½kx² measured from its natural length. Mechanical energy K + U stays constant when only conservative forces do work. With friction or other nonconservative work, Δ(K + U) = W<sub>nc</sub>.</p><p>A 2 kg slider descends 3 m vertically and loses 12 J to friction. With g = 10 m/s² and an initial speed of zero, its final kinetic energy is 2 × 10 × 3 − 12 = 48 J. The speed is √48 ≈ 6.93 m/s.</p>
</section>

<section id="section-3">
    <h2>Power and vertical circles</h2>
    <p>Average power is work divided by time and instantaneous power is F · v. A lift motor pulling vertically with 900 N at a steady 2 m/s delivers 1800 W. In a vertical circle with a light string, tension and weight both point towards the centre at the top. There mg + T = mv²/r. The limiting speed keeps T = 0, so v<sub>top,min</sub> = √(gr). With no losses, conservation of energy over the height change 2r gives v<sub>bottom,min</sub> = √(5gr).</p>
</section>

<section id="section-4">
    <h2>Collisions</h2>
    <p>Conserve total momentum when the net external impulse is negligible. Elastic collisions also conserve total kinetic energy. In a perfectly inelastic collision the bodies stick. For a 1 kg cart at 8 m/s sticking to a stationary 3 kg cart, v = 8/4 = 2 m/s. The initial kinetic energy is 32 J and the final value is 8 J. The missing 24 J is transferred to forms such as internal energy and sound. For a collision in a plane, conserve x and y momentum separately.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Find the work necessary to compress a spring with k = 400 N/m by 0.10 m quasistatically.</li><li>A 6 N force at 60° acts during a 5 m displacement. Find the work.</li><li>A motor raises 30 kg by 4 m in 3 s at constant speed. Find the useful output power for g = 10 m/s².</li></ol><p><strong>Answers.</strong> (1) 2 J, from ½kx². (2) 15 J. (3) 400 W, from mgh/t.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim

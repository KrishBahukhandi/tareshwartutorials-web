@section('outline')
    <ol>
        <li><a href="#section-1">Light as waves and photons</a></li>
        <li><a href="#section-2">The photoelectric effect and early observations</a></li>
        <li><a href="#section-3">Einstein’s photoelectric equation</a></li>
        <li><a href="#section-4">Experimental curves and stopping potential</a></li>
        <li><a href="#section-5">Matter waves and the de Broglie relation</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Unit VII. Notes, worked examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Light as waves and photons</h2>
    <p>Light gives interference and diffraction patterns, which reveal its wave behaviour. In the photoelectric effect, light transfers energy to electrons in discrete packets. A packet of electromagnetic radiation is a photon with energy E = hν = hc/λ in vacuum. Here h = 6.626 × 10<sup>−34</sup> J s, ν is frequency and c is the speed of light in vacuum. Higher frequency means more energy per photon. At fixed frequency, a brighter beam delivers more photons per unit time to the same surface.</p>
    <p>Energy is often expressed in electronvolts for atomic processes. One electronvolt is the energy gained by a particle of elementary charge magnitude e across a potential difference of one volt. Use 1 eV = 1.602 × 10<sup>−19</sup> J. For light in vacuum, hc ≈ 1240 eV nm, which is convenient when a wavelength is given in nanometres.</p>
</section>

<section id="section-2">
    <h2>The photoelectric effect and early observations</h2>
    <p>Photoelectric emission occurs when light incident on a surface causes electrons to escape. The smallest energy an electron needs to escape from that material's surface is its work function φ. It depends on the material and surface condition. At the threshold frequency ν<sub>0</sub>, the photon supplies exactly the work function. The corresponding longest effective wavelength is λ<sub>0</sub> = c/ν<sub>0</sub>.</p>
    <p>Hertz found that ultraviolet illumination made a spark discharge easier across a gap. In later experiments, Lenard examined electrons emitted from a metal under illumination using a collector and a potential difference to analyse their motion. The controlled arrangement lets us distinguish how many electrons are collected from how much kinetic energy the fastest electrons carry.</p>
    <ul>
    <li>Below a material's threshold frequency, ordinary photoelectric emission fails even if the light intensity is raised.</li>
    <li>Above threshold, at fixed frequency, stronger illumination generally increases the number of emitted electrons per second.</li>
    <li>Emission begins without a measurable time lag in the standard experiment. Increasing frequency raises the maximum photoelectron energy.</li>
    </ul>
</section>

<section id="section-3">
    <h2>Einstein’s photoelectric equation</h2>
    <p>In the one-photon model, an electron absorbs a photon of energy hν. Part of that energy is needed to escape. The greatest possible remaining kinetic energy is K<sub>max</sub> = hν − φ. Other emitted electrons may have less kinetic energy because of how deeply they originated and energy lost before escape. Use φ = hν<sub>0</sub> to rewrite the equation as K<sub>max</sub> = h(ν − ν<sub>0</sub>) for ν ≥ ν<sub>0</sub>. A negative value for hν − φ indicates that the incident photon energy falls below threshold.</p>
    <p><strong>Worked example.</strong> Light of wavelength 300 nm falls on a surface with φ = 2.50 eV. The incident photon has energy 1240/300 ≈ 4.13 eV. The maximum electron kinetic energy is 4.13 − 2.50 = 1.63 eV. The threshold wavelength is 1240/2.50 = 496 nm. Since 300 nm is shorter than 496 nm, the light can cause emission.</p>
</section>

<section id="section-4">
    <h2>Experimental curves and stopping potential</h2>
    <p>A positive collector attracts electrons and increases the fraction collected. With sufficient positive potential the current reaches saturation, when essentially all emitted photoelectrons reach the collector. A negative collector repels electrons. If V<sub>0</sub> is the positive magnitude of the retarding potential at which the photocurrent drops to zero, the fastest photoelectron has K<sub>max</sub> = eV<sub>0</sub>. In the worked example above, the stopping potential magnitude is 1.63 V.</p>
    <table><thead><tr><th scope="col">Change</th><th scope="col">Result and reason</th></tr></thead><tbody>
    <tr><td>Increase intensity at fixed frequency above threshold</td><td>Saturation current increases because more electrons are emitted. The stopping potential is unchanged.</td></tr>
    <tr><td>Increase frequency with the same surface</td><td>Maximum kinetic energy and stopping potential increase. Saturation current also depends on photon flux and collection conditions.</td></tr>
    <tr><td>Plot V<sub>0</sub> versus ν above threshold</td><td>The line has slope h/e and meets the frequency axis at ν<sub>0</sub>. The slope is independent of the choice of metal.</td></tr>
    </tbody></table>
</section>

<section id="section-5">
    <h2>Matter waves and the de Broglie relation</h2>
    <p>A moving particle of momentum p has an associated de Broglie wavelength λ = h/p. For a particle of mass m at nonrelativistic speed v, use p = mv. A particle accelerated from rest through a potential difference of magnitude V gains kinetic energy |q|V, so p = √(2m|q|V) and λ = h/√(2m|q|V). The wavelength decreases as the momentum increases. Light photons also obey p = h/λ.</p>
    <p><strong>Worked example.</strong> For an electron accelerated from rest through 150 V, use m<sub>e</sub> = 9.11 × 10<sup>−31</sup> kg and e = 1.602 × 10<sup>−19</sup> C. Substitution gives λ ≈ 1.00 × 10<sup>−10</sup> m, about 0.10 nm. That wavelength is on the scale of interatomic spacing, which is why crystal diffraction can reveal an electron beam's wave behaviour.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol>
    <li><strong>How can a dim ultraviolet source produce electrons when a bright red source fails?</strong> The ultraviolet photon energy can exceed the work function while the energy of each red photon remains below it.</li>
    <li><strong>Find the maximum kinetic energy when the stopping potential is 0.80 V.</strong> K<sub>max</sub> = eV<sub>0</sub> = 0.80 eV ≈ 1.28 × 10<sup>−19</sup> J.</li>
    <li><strong>What happens to an electron’s wavelength if its accelerating voltage increases from 100 V to 400 V?</strong> Its nonrelativistic wavelength varies as 1/√V and is halved.</li>
    <li><strong>At equal momentum, which has the larger wavelength, a proton or an electron?</strong> They have the same wavelength because λ depends only on p.</li>
    </ol>
    <p>See the <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Class XII Physics theory syllabus for 2026–27</a>.</p>
</section>

@endverbatim

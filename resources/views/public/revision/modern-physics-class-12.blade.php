@section('outline')
    <ol>
        <li><a href="#section-1">Photons and the photoelectric effect</a></li>
        <li><a href="#section-2">Matter waves and atoms</a></li>
        <li><a href="#section-3">Nuclear binding and semiconductors</a></li>
        <li><a href="#section-4">Combine a graph, spectrum and energy balance</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · Dual Nature of Radiation and Matter, Atoms, Nuclei and Electronic Devices. This guide groups Units VII–IX.</p>

@verbatim
<section id="section-1">
    <h2>Photons and the photoelectric effect</h2>
    <p>A photon of frequency f carries energy hf, equivalently hc/λ. In the photoelectric effect, a surface emits electrons when photon energy reaches its work function φ. Einstein’s equation K<sub>max</sub> = hf − φ gives the fastest emitted electrons. The stopping potential satisfies eV<sub>s</sub> = K<sub>max</sub>. Above threshold, raising intensity at fixed frequency generally increases the number emitted. Raising frequency at fixed material raises their maximum kinetic energy.</p><p><strong>Worked example.</strong> A 4.8 eV photon strikes a metal with work function 2.0 eV. The maximum electron kinetic energy is 2.8 eV, stopped by a retarding potential of magnitude 2.8 V. At 1.8 eV photon energy, the single-photon model predicts no emission.</p>
</section>

<section id="section-2">
    <h2>Matter waves and atoms</h2>
    <p>De Broglie wavelength is λ = h/p. An electron accelerated through potential difference V acquires kinetic energy eV. For nonrelativistic speed, p = √(2meV), giving λ = h/√(2meV). Multiplying accelerating voltage by four halves the wavelength.</p><p>Large-angle deflections of a small fraction of alpha particles in Rutherford scattering indicate concentrated positive charge in a small nucleus. Bohr’s hydrogen model assigns E<sub>n</sub> = −13.6/n² eV and orbital radius proportional to n². A downward transition emits a photon with energy equal to the difference. From n = 2 to n = 1, it is 13.6 − 3.4 = 10.2 eV.</p>
</section>

<section id="section-3">
    <h2>Nuclear binding and semiconductors</h2>
    <p>A nucleus has Z protons and A − Z neutrons, where A is mass number. A bound nucleus has less mass than its free constituents. Binding energy is Δmc², often compared per nucleon. Energy can be released when lighter nuclei combine or heavy nuclei split into products with greater binding energy per nucleon. Total energy and charge are conserved.</p><p>In a semiconductor, mobile electrons and holes can both contribute to current. Donor doping produces n-type material, and acceptor doping produces p-type material. At a p–n junction a depletion region forms. Forward bias reduces the barrier, allowing much larger current than under ordinary reverse bias. This asymmetry allows a diode to rectify alternating current.</p>
</section>

<section id="section-4">
    <h2>Combine a graph, spectrum and energy balance</h2>
    <p><strong>Photoelectric graph.</strong> In a graph of stopping potential against frequency, the intercept on the frequency axis is the threshold. For a metal with work function 2.0 eV, photons of 3.2 eV produce maximum kinetic energy 1.2 eV and a stopping potential of 1.2 V. Lower-intensity light of the same frequency changes the emission rate, with the same maximum kinetic energy in the model.</p><p><strong>Spectral transition.</strong> Hydrogen has E<sub>n</sub> = −13.6/n² eV. A transition from n = 3 to 2 drops from approximately −1.51 to −3.40 eV. The emitted photon has about 1.89 eV. Exciting from 2 to 3 requires that energy as input.</p><p><strong>Nuclear and electronic scales.</strong> Compare mass deficit with total mass of separated nucleons to find binding energy. If the deficit is 0.010 u, use 931.5 MeV/u to obtain about 9.3 MeV. In a semiconductor, a small energy gap allows some carriers at ordinary temperatures. Doping changes which carrier is abundant. In a forward-biased p–n junction the barrier is reduced; rectification exploits different currents for opposite polarities.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>What is the threshold photon energy of a metal whose work function is 2.5 eV?</li><li>Find the photon energy emitted when a hydrogen electron goes from n = 3 to n = 2.</li><li>A nucleus has mass defect 0.020 u. Find its binding energy using 1 u·c² ≈ 931.5 MeV.</li></ol><p><strong>Answers.</strong> (1) 2.5 eV. (2) 13.6(1/4 − 1/9) ≈ 1.89 eV. (3) 18.63 MeV.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim

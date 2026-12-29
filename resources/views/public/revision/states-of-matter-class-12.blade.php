@section('outline')
    <ol>
        <li><a href="#section-1">Particle view of states</a></li>
        <li><a href="#section-2">Gas laws and mixtures</a></li>
        <li><a href="#section-3">Kinetic ideas and real gases</a></li>
        <li><a href="#section-4">From mixtures of gases to dissolved gases</a></li>
        <li><a href="#section-5">Liquid properties and practice</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Supplementary Chemistry · Gas laws are formative material in the Class XI 2026–27 curriculum. Liquid-state properties are enrichment, with a bridge to Class XII Solutions.</p>

@verbatim
<section id="section-1">
    <h2>Particle view of states</h2>
    <p>Particles in solids vibrate around relatively fixed positions. Liquid particles remain close but exchange neighbours, permitting flow. In a gas, typical separations are much larger and particles travel between collisions. A change of state changes the arrangement and interactions of particles. A pure substance can absorb energy during a phase change without its temperature rising at the phase-equilibrium pressure.</p><p>Use kelvin for gas-law ratios, with T/K = temperature in °C + 273.15. Keep pressure and volume units consistent with the chosen value of R.</p>
</section>

<section id="section-2">
    <h2>Gas laws and mixtures</h2>
    <ul><li>At fixed temperature and amount, Boyle’s law gives PV constant.</li><li>At fixed pressure and amount, Charles’s law gives V/T constant.</li><li>At fixed volume and amount, P/T stays constant.</li><li>At fixed pressure and temperature, equal volumes of ideal gases contain equal numbers of particles.</li></ul><p>Combine these results as PV = nRT. For an ideal mixture, total pressure is the sum of partial pressures, with P<sub>i</sub> = x<sub>i</sub>P<sub>total</sub>. If 2 mol N₂ and 1 mol O₂ make a mixture at 300 kPa, the partial pressures are 200 kPa and 100 kPa.</p>
</section>

<section id="section-3">
    <h2>Kinetic ideas and real gases</h2>
    <p>The kinetic model treats molecules as particles moving randomly with elastic collisions. Their impacts on container walls produce pressure. The mean translational kinetic energy is 3k<sub>B</sub>T/2 per molecule, so molecules of different masses at equal temperature have equal mean translational energy but different typical speeds.</p><p>Real molecules occupy volume and exert forces. At low density and high temperature, the ideal approximation often works well. The compressibility factor Z = PV/(nRT) is 1 for an ideal gas. Attractive forces can produce Z &lt; 1 where they dominate, whereas repulsion and finite molecular size can produce Z &gt; 1 at high compression. The van der Waals model uses (P + an²/V²)(V − nb) = nRT to account for both tendencies approximately.</p>
</section>

<section id="section-4">
    <h2>From mixtures of gases to dissolved gases</h2>
    <p>In a gas mixture, calculate partial pressure as mole fraction times the total pressure. A dissolved gas can also be in equilibrium with the gas phase. Under the introductory Henry’s-law model at fixed temperature, partial pressure is proportional to dissolved mole fraction.</p><p><strong>Worked example.</strong> If a sealed mixture at 5 atm is 20% CO₂ by mole, its partial pressure is 1 atm. At the same temperature, doubling CO₂ partial pressure doubles the equilibrium dissolved mole fraction while the proportionality remains valid. Total pressure alone is insufficient if the gas composition changes too.</p><p>Liquids and real-gas models in this guide provide useful physical context for work on Class XII Solutions.</p>
</section>

<section id="section-5">
    <h2>Liquid properties and practice</h2>
    <p>Vapour pressure describes liquid–vapour equilibrium at a given temperature. Boiling occurs when vapour pressure reaches external pressure. Surface tension reflects the energy cost of increasing surface area. Viscosity measures resistance to flow. Raising temperature usually lowers the viscosity of a liquid.</p><ol><li>At constant temperature a 6 L sample at 80 kPa is compressed to 2 L. Find its pressure.</li><li>How does an ideal gas volume change at fixed pressure when it warms from 300 K to 360 K?</li><li>Why does water boil at a lower temperature at high altitude?</li></ol><p><strong>Answers.</strong> (1) 240 kPa. (2) It becomes 360/300 = 1.2 times the original volume. (3) Lower atmospheric pressure is reached by the vapour pressure at a lower temperature.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Chemistry_SecP2_2026-27.pdf">CBSE Chemistry curriculum, 2026–27</a></p>
</section>

@endverbatim

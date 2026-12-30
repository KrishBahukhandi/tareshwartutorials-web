@section('outline')
    <ol>
        <li><a href="#section-1">Nuclear composition, notation and size</a></li>
        <li><a href="#section-2">The force that binds nucleons</a></li>
        <li><a href="#section-3">Mass defect and binding energy</a></li>
        <li><a href="#section-4">The binding curve, fission and fusion</a></li>
        <li><a href="#section-5">Worked examples</a></li>
        <li><a href="#section-6">Board-style questions with answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">CBSE Class 12 Physics, Chapter 13. The theory covers nuclear composition and size, nuclear force, mass–energy equivalence, mass defect, binding energy per nucleon, fission and fusion.</p>

@verbatim
<section id="section-1">
    <h2>Nuclear composition, notation and size</h2>
    <p>A nuclide is specified by its proton count <em>Z</em> and nucleon count <em>A</em>. In the notation <sup>A</sup><sub>Z</sub>X, the element symbol X is determined by <em>Z</em> and the neutron count is <em>N</em> = <em>A</em> − <em>Z</em>. Protons and neutrons are both nucleons. A neutral atom also has <em>Z</em> electrons, which lie outside its nucleus.</p>
    <p>Isotopes have the same <em>Z</em> and different <em>A</em>, as in carbon-12 and carbon-14. Isobars have the same <em>A</em> and different <em>Z</em>. Isotones share the same neutron count. For example, carbon-13 and nitrogen-14 each have seven neutrons.</p>
    <p>Nuclear measurements give the approximate radius <em>R</em> = <em>R</em><sub>0</sub><em>A</em><sup>1/3</sup>, with <em>R</em><sub>0</sub> ≈ 1.2 fm and 1 fm = 10<sup>−15</sup> m. The spherical volume 4π<em>R</em><sup>3</sup>/3 is proportional to <em>A</em>. The nuclear mass also grows approximately in proportion to <em>A</em>, so the average density of nuclei changes relatively little with size.</p>
</section>

<section id="section-2">
    <h2>The force that binds nucleons</h2>
    <p>Electric repulsion between protons would push them apart. A much stronger attractive interaction over typical nucleon separations allows a nucleus to exist. This nuclear force acts between neutron pairs, proton pairs, and proton–neutron pairs. After subtracting electric effects, its strength for the three pairs is broadly similar in comparable states.</p>
    <p>Nuclear attraction falls off rapidly at separations of a few femtometres. At very small separations the interaction becomes strongly repulsive, which helps prevent nuclei from collapsing. Each nucleon feels nuclear attraction mainly from nearby nucleons. This limited range matters when comparing a small nucleus with a large one. Coulomb repulsion extends across the entire nucleus.</p>
</section>

<section id="section-3">
    <h2>Mass defect and binding energy</h2>
    <p>A bound nucleus has a lower rest mass than its separated nucleons. With nuclear masses, the mass defect is Δ<em>m</em> = <em>Z m</em><sub>p</sub> + (<em>A</em> − <em>Z</em>)<em>m</em><sub>n</sub> − <em>M</em><sub>nucleus</sub>. Its binding energy is <em>B</em> = Δ<em>m c</em><sup>2</sup>. This positive energy is the minimum energy required to separate the ground-state nucleus into isolated nucleons at rest. The same amount is released when those nucleons form that ground state.</p>
    <p>Mass tables often give neutral-atom masses. In school calculations use the hydrogen atom mass <em>m</em>(<sup>1</sup>H) in place of the proton mass and subtract the neutral mass <em>M</em><sub>atom</sub>. The electron rest masses cancel on the two sides. Electron binding energies are small on the nuclear energy scale and are usually neglected at this level.</p>
    <p>When Δ<em>m</em> is in atomic mass units, multiply by 931.5 MeV per u. If the difference is in kilograms, multiply by <em>c</em><sup>2</sup> to obtain joules. Divide <em>B</em> by <em>A</em> to compare average binding for nuclei of different mass numbers.</p>
</section>

<section id="section-4">
    <h2>The binding curve, fission and fusion</h2>
    <table><thead><tr><th scope="col">Region on the curve</th><th scope="col">What the graph shows</th></tr></thead><tbody><tr><td>Light nuclei</td><td>Binding energy per nucleon generally rises steeply with <em>A</em>, with local variations.</td></tr><tr><td>Iron and nickel region</td><td>The curve reaches its broad maximum near 8.8 MeV per nucleon.</td></tr><tr><td>Very heavy nuclei</td><td>The average binding gradually decreases as more protons contribute electric repulsion.</td></tr></tbody></table>
    <p>In fission, a heavy nucleus divides into smaller nuclei. In fusion, light nuclei combine to form a heavier nucleus. Both can release energy if the final products have greater total binding energy and hence a smaller total rest mass. Extra energy appears as kinetic energy and radiation. The binding curve shows where energy release is possible. It does not predict the rate of a reaction.</p>
    <p>The positively charged participants in fusion repel each other. In stars, high temperatures and quantum tunnelling make it possible for some nuclei to come close enough to fuse. In interpreting either process, use the complete set of products, including any free particles, and track total electric charge and nucleon number.</p>
</section>

<section id="section-5">
    <h2>Worked examples</h2>
    <ol><li><strong>Find a nuclear radius.</strong> With the radius model, a nucleus with <em>A</em> = 64 has <em>R</em> ≈ 1.2 × 64<sup>1/3</sup> = 4.8 fm. Its diameter is about 9.6 fm.</li><li><strong>Calculate binding energy.</strong> For helium-4, use neutral atomic mass 4.00260 u, hydrogen atom mass 1.00783 u and neutron mass 1.00866 u. Δ<em>m</em> = 2(1.00783) + 2(1.00866) − 4.00260 = 0.03038 u. Then <em>B</em> ≈ 28.3 MeV and <em>B/A</em> ≈ 7.07 MeV per nucleon. Round only after the subtraction because the masses being compared are close together.</li></ol>
</section>

<section id="section-6">
    <h2>Board-style questions with answers</h2>
    <ol><li><strong>Why do two nuclei with mass numbers 27 and 216 have nearly equal densities?</strong> Their radius ratio is 1:2 and volume ratio is about 1:8. The masses are also in roughly the ratio 1:8.</li><li><strong>Can a heavier nucleus have a greater total binding energy but a smaller binding energy per nucleon?</strong> Yes. A nucleus with 200 nucleons at 7 MeV each has 1,400 MeV total. A nucleus with 50 nucleons at 8 MeV each has only 400 MeV but greater average binding.</li><li><strong>Compare fission and fusion using the graph.</strong> Sketch energy per nucleon on the vertical axis and mass number on the horizontal axis. Show heavy parents moving to smaller, more tightly bound products in fission, and light reactants moving to heavier, more tightly bound products in fusion.</li></ol>
    <p>See the <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Class XII Physics theory syllabus for 2026–27</a>.</p>
</section>

@endverbatim

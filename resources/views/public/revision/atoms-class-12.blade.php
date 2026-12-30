@section('outline')
    <ol>
        <li><a href="#section-1">Alpha-particle scattering and Rutherford’s atom</a></li>
        <li><a href="#section-2">Why Bohr introduced stationary orbits</a></li>
        <li><a href="#section-3">Radius and speed of the nth orbit</a></li>
        <li><a href="#section-4">Energy levels and ionisation</a></li>
        <li><a href="#section-5">Hydrogen line spectra</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Unit VIII. Notes, worked examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Alpha-particle scattering and Rutherford’s atom</h2>
    <p>Rutherford's scattering model was developed to explain data obtained by Geiger and Marsden. A narrow beam of positively charged alpha particles was directed at a thin gold foil. A scintillating screen helped count particles emerging at different angles. A very thin foil reduces the likelihood that a single particle undergoes many large deflections in succession.</p>
    <table><thead><tr><th scope="col">Observation</th><th scope="col">Inference</th></tr></thead><tbody>
    <tr><td>Most alpha particles travelled almost straight through</td><td>Most of the atom's volume contains no concentrated positive charge.</td></tr>
    <tr><td>Some particles were appreciably deflected</td><td>Electrostatic repulsion can bend trajectories that pass close to a positive centre.</td></tr>
    <tr><td>A few came back at large angles</td><td>The positive charge and nearly all the mass are concentrated in a region very small compared with the atom.</td></tr>
    </tbody></table>
    <p>Rutherford's model puts the nucleus at the centre and electrons around it. A near head-on alpha particle slows as its initial kinetic energy becomes electrostatic potential energy. In a close pass away from the centreline, the particle typically bends and leaves along a different direction. A diffuse positive charge would be too weak to account for the observed backward scattering.</p>
</section>

<section id="section-2">
    <h2>Why Bohr introduced stationary orbits</h2>
    <p>A classical electron in a circular orbit is accelerating and should radiate continuously. It would lose energy and move toward the nucleus, so Rutherford's model alone does not explain stable atoms. It also does not explain why a low-density hydrogen gas emits distinct wavelengths. Bohr proposed a hydrogen model with a discrete set of allowed states.</p>
    <ol>
    <li>In an allowed stationary orbit the electron has a fixed energy and does not radiate by virtue of being in that orbit.</li>
    <li>The angular momentum of the electron in orbit n is m<sub>e</sub>v<sub>n</sub>r<sub>n</sub> = nℏ, where n = 1, 2, 3, … and ℏ = h/(2π).</li>
    <li>A change of state involves a photon whose energy hν equals the magnitude of the energy difference. The atom emits when it moves to a lower energy and absorbs when it moves to a higher one.</li>
    </ol>
    <p>The ground state has n = 1. States with higher n are excited states. In the Bohr model n labels allowed orbits. Modern quantum mechanics describes an electron using probability distributions rather than well-defined circular paths.</p>
</section>

<section id="section-3">
    <h2>Radius and speed of the nth orbit</h2>
    <p>Let k = 1/(4πε<sub>0</sub>) and treat the hydrogen nucleus as stationary. The electrostatic attraction supplies the inward force, so m<sub>e</sub>v<sub>n</sub><sup>2</sup>/r<sub>n</sub> = ke<sup>2</sup>/r<sub>n</sub><sup>2</sup>. Square the angular-momentum equation and insert m<sub>e</sub>v<sub>n</sub><sup>2</sup> = ke<sup>2</sup>/r<sub>n</sub> to get m<sub>e</sub>ke<sup>2</sup>r<sub>n</sub> = n<sup>2</sup>ℏ<sup>2</sup>. Therefore r<sub>n</sub> = n<sup>2</sup>ℏ<sup>2</sup>/(m<sub>e</sub>ke<sup>2</sup>) = n<sup>2</sup>a<sub>0</sub>, where a<sub>0</sub> = 5.29 × 10<sup>−11</sup> m.</p>
    <p>Using the force equation again or substituting this radius into the angular-momentum relation gives v<sub>n</sub> = ke<sup>2</sup>/(nℏ) ≈ (2.19 × 10<sup>6</sup> m s<sup>−1</sup>)/n. Thus r grows as n<sup>2</sup> while v falls as 1/n.</p>
    <p><strong>Worked example.</strong> For n = 3, r<sub>3</sub> = 9a<sub>0</sub> ≈ 4.76 × 10<sup>−10</sup> m and v<sub>3</sub> ≈ 7.30 × 10<sup>5</sup> m s<sup>−1</sup>.</p>
</section>

<section id="section-4">
    <h2>Energy levels and ionisation</h2>
    <p>Taking zero potential energy at infinite separation gives U = −ke<sup>2</sup>/r. The force equation gives K = ½m<sub>e</sub>v<sup>2</sup> = ke<sup>2</sup>/(2r). The total energy is E = K + U = −ke<sup>2</sup>/(2r). Substituting r<sub>n</sub> yields E<sub>n</sub> = −13.6 eV/n<sup>2</sup> for hydrogen.</p>
    <p>The negative sign indicates that an electron in the orbit is bound. For n = 1, 2 and 3 the energies are −13.60 eV, −3.40 eV and about −1.51 eV. Levels crowd closer together as n increases and approach 0 eV. Excitation raises the atom from one bound energy to another. Ionisation raises the electron to the free state, starting at E = 0.</p>
    <p><strong>Worked example.</strong> A ground-state hydrogen atom needs 10.2 eV for excitation to n = 2 because −3.4 − (−13.6) = 10.2 eV. An atom already in n = 2 needs only 3.4 eV to ionise. Choose the energy of the actual starting state before taking the difference.</p>
</section>

<section id="section-5">
    <h2>Hydrogen line spectra</h2>
    <p>A hot, low-density hydrogen gas emits light at particular wavelengths because downward transitions involve particular energy differences. If a beam with a continuous range of wavelengths passes through cooler hydrogen, the gas absorbs selected wavelengths for upward transitions. The matching energy gaps give corresponding bright emission and dark absorption lines when the appropriate states are populated.</p>
    <p>Hydrogen lines form series. Emission transitions ending at n = 1 make the ultraviolet Lyman series. Transitions ending at n = 2 make the Balmer series, which includes prominent visible lines. Transitions ending at n = 3 make the infrared Paschen series. A larger energy gap corresponds to a higher photon frequency and a shorter wavelength. CBSE treats hydrogen line spectra qualitatively.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol>
    <li><strong>Which observation provides evidence for concentrated positive charge?</strong> The small number of alpha particles deflected through large angles. Such deflections require a strong repulsion in a small region.</li>
    <li><strong>Compare n = 2 with n = 4.</strong> r<sub>4</sub>/r<sub>2</sub> = 4, v<sub>4</sub>/v<sub>2</sub> = ½ and |E<sub>4</sub>|/|E<sub>2</sub>| = ¼.</li>
    <li><strong>Why is the lowest state also the most tightly bound?</strong> E<sub>1</sub> is farthest below the zero of energy at separation. Removing that electron needs the greatest energy.</li>
    <li><strong>Does a downward transition radiate more energy when the gap is larger?</strong> Yes. The photon carries the lost energy, so a larger gap means a higher frequency.</li>
    </ol>
    <p>See the <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Class XII Physics theory syllabus for 2026–27</a>.</p>
</section>

@endverbatim

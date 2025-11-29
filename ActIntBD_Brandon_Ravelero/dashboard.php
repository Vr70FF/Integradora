<?php
session_start();
include 'includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Innovaciones Tecnológicas</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <div class="particles" id="particles-js"></div>
    
    <div id="main-page">
        <header>
            <div class="container">
                <nav>
                    <div class="logo"></div>
                    <ul class="nav-links">
                        <li><a href="#home">Inicio</a></li>
                        <li><a href="#hardware">Hardware</a></li>
                        <li><a href="#software">Software</a></li>
                        <li><span class="user-welcome">Bienvenido:  <?php echo $_SESSION['name']; ?></span></li>
                        <li><a href="logout.php">Cerrar Sesión</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <section id="home" class="hero">
            <div class="container">
                <p>Explora las innovaciones tecnológicas más revolucionarias que están transformando nuestro mundo. Desde computación cuántica hasta inteligencia artificial avanzada.</p>
                <a href="#hardware" class="btn btn-primary">Descubrir Innovaciones</a>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <h2 class="section-title">Innovaciones Destacadas</h2>
                <div class="innovation-grid">
                    <!-- Procesador Cuántico -->
                    <div class="innovation-card">
                        <div class="innovation-content">
                            <h3>Procesador Cuántico Q-2024</h3>
                            <p>Revolucionario procesador que utiliza principios de la mecánica cuántica para realizar cálculos a velocidades impensables.</p>
                            <a href="#quantum-processor" class="read-more">Explorar Tecnología</a>
                        </div>
                    </div>
                    
                    <!-- Red Neuronal -->
                    <div class="innovation-card">
                        <div class="innovation-content">
                            <h3>Red Neuronal Adaptativa</h3>
                            <p>Sistema de inteligencia artificial que se adapta automáticamente a nuevos datos sin necesidad de reprogramación.</p>
                            
                            <a href="#neural-network" class="read-more">Explorar Tecnología</a>
                        </div>
                    </div>
                    
                    <!-- Batería Estado Sólido -->
                    <div class="innovation-card">
                        <div class="innovation-content">
                            <h3>Batería de Estado Sólido</h3>
                            <p>Tecnología de almacenamiento energético que promete mayor densidad, seguridad y vida útil.</p>
                            
                            <a href="#solid-state-battery" class="read-more">Explorar Tecnología</a>
                        </div>
                    </div>

                    <!-- Computación Fotónica -->
                    <div class="innovation-card">
                        <div class="innovation-content">
                            <h3>Computación Fotónica</h3>
                            <p>Procesadores que utilizan fotones en lugar de electrones para lograr velocidades extraordinarias.</p>
                            
                            <a href="#photonic-computing" class="read-more">Explorar Tecnología</a>
                        </div>
                    </div>

                    <!-- IA Cuántica -->
                    <div class="innovation-card">
                        <div class="innovation-content">
                            <h3>Inteligencia Artificial Cuántica</h3>
                            <p>Fusión de computación cuántica con algoritmos de IA para resolver problemas complejos.</p>
                            
                            <a href="#quantum-ai" class="read-more">Explorar Tecnología</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN HARDWARE -->
        <section id="hardware" class="section">
            <div class="container">
                <h2 class="section-title">Innovaciones en Hardware</h2>
                
                <!-- Procesador Cuántico -->
                <div id="quantum-processor" class="innovation-detail">
                    <h2>Procesador Cuántico Q-2024: La Nueva Era de la Computación</h2>
                    
                    
                    
                    <p>El procesador cuántico Q-2024 representa el pináculo de la investigación en computación cuántica, combinando avances en superconductividad, criogenia y teoría cuántica para crear el sistema más potente jamás construido.</p>
                    
                    <h3>Arquitectura Revolucionaria</h3>
                    <p>Basado en una arquitectura modular de 128 qubits de alta fidelidad, el Q-2024 implementa corrección de errores cuánticos en tiempo real, permitiendo operaciones estables durante períodos extendidos.</p>
                    
                    
                    
                    <h3>Aplicaciones Transformadoras</h3>
                    <ul>
                        <li><strong>Descubrimiento de Medicamentos:</strong> Simulación de moléculas complejas para desarrollo farmacéutico</li>
                        <li><strong>Optimización Logística:</strong> Resolución de problemas de rutas y distribución a escala global</li>
                        <li><strong>Criptografía:</strong> Desarrollo de sistemas de seguridad inviolables</li>
                        <li><strong>Modelado Climático:</strong> Predicciones meteorológicas de alta precisión</li>
                    </ul>
                    
                    <h3>Línea de Tiempo de Desarrollo</h3>
                    <p>El proyecto inició en 2018 con investigaciones fundamentales en materiales superconductores. Para 2020, el primer prototipo de 16 qubits demostró viabilidad. En 2022, se logró la arquitectura modular actual, culminando en el Q-2024 con capacidades comerciales.</p>
                    
                    <div class="nav-buttons">
                        <a href="#home" class="nav-btn">Volver al Inicio</a>
                        <a href="#neural-network" class="nav-btn">Siguiente Innovación</a>
                    </div>
                </div>

                <!-- Batería Estado Sólido -->
                <div id="solid-state-battery" class="innovation-detail">
                    <h2>Batería de Estado Sólido EnergyMax</h2>
                    
                    
                    
                    <p>La tecnología EnergyMax redefine los límites del almacenamiento energético mediante electrolitos sólidos cerámicos que eliminan los riesgos de inflamabilidad y aumentan drásticamente la densidad energética.</p>
                    
                    <h3>Tecnología de Vanguardia</h3>
                    <p>Utilizando una combinación patentada de sulfuros de litio y estructuras cristalinas avanzadas, EnergyMax logra una conductividad iónica comparable a los electrolitos líquidos pero con la seguridad de los sólidos.</p>
                    
                    
                    
                    <h3>Impacto en la Industria</h3>
                    <ul>
                        <li><strong>Movilidad Eléctrica:</strong> Autonomías de 1000+ km por carga</li>
                        <li><strong>Almacenamiento Grid:</strong> Estabilización de redes eléctricas renovables</li>
                        <li><strong>Dispositivos Portátiles:</strong> Semanas de autonomía en electrónica de consumo</li>
                        <li><strong>Aeroespacial:</strong> Propulsión eléctrica para drones y satélites</li>
                    </ul>
                    
                    <h3>Proceso de Desarrollo</h3>
                    <p>Iniciado en 2019 con investigación en materiales cerámicos, el proyecto superó desafíos de interfaz electrodo-electrolito en 2021. Las pruebas a escala industrial comenzaron en 2023, demostrando viabilidad comercial para 2024.</p>
                    
                    <div class="nav-buttons">
                        <a href="#quantum-ai" class="nav-btn">Innovación Anterior</a>
                        <a href="#home" class="nav-btn">Volver al Inicio</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN SOFTWARE -->
        <section id="software" class="section">
            <div class="container">
                <h2 class="section-title">Innovaciones en Software</h2>
                
                <!-- Red Neuronal Adaptativa -->
                <div id="neural-network" class="innovation-detail">
                    <h2>Red Neuronal Adaptativa NeuroAdapt: IA que Evoluciona</h2>
                    
                    
                    
                    <p>NeuroAdapt representa un paradigma shift en inteligencia artificial, implementando algoritmos de aprendizaje continuo que permiten a los sistemas adaptarse a nuevos entornos sin olvidar conocimientos previos.</p>
                    
                    <h3>Arquitectura de Vanguardia</h3>
                    <p>Combina redes neuronales profundas con mecanismos de memoria basados en hippocampus artificial, permitiendo retención selectiva y transferencia de conocimiento entre dominios.</p>
                    
                   
                    
                    <h3>Aplicaciones Revolucionarias</h3>
                    <ul>
                        <li><strong>Diagnóstico Médico:</strong> Sistemas que aprenden de nuevos casos médicos en tiempo real</li>
                        <li><strong>Robótica Autónoma:</strong> Adaptación a entornos dinámicos sin reprogramación</li>
                        <li><strong>Finanzas Predictivas:</strong> Modelos que evolucionan con mercados cambiantes</li>
                        <li><strong>Educación Personalizada:</strong> Tutores IA que se adaptan al estilo de aprendizaje</li>
                    </ul>
                    
                    <h3>Desarrollo e Implementación</h3>
                    <p>El proyecto comenzó en 2020 con investigación en plasticidad neuronal artificial. En 2022, se implementaron los primeros algoritmos de consolidación de memoria. La versión actual integra transfer learning y meta-aprendizaje para adaptación instantánea.</p>
                    
                    <div class="nav-buttons">
                        <a href="#quantum-processor" class="nav-btn">Innovación Anterior</a>
                        <a href="#quantum-ai" class="nav-btn">Siguiente Innovación</a>
                    </div>
                </div>

                <div id="quantum-ai" class="innovation-detail">
                    <h2>Inteligencia Artificial Cuántica</h2>
                    
                    
                    
                    <p>campo interdisciplinario que combina los principios de la computación cuántica con los algoritmos y técnicas de la inteligencia artificial, especialmente en áreas como el aprendizaje automático, las redes neuronales y los modelos de lenguaje de gran tamaño (LLM). </p>
                    
                    <h3>Qubits y Superposición</h3>
                    <p>A diferencia de los bits clásicos, que solo pueden estar en un estado 0 o 1, los qubits (bits cuánticos) pueden existir en una superposición de ambos estados simultáneamente. Esto significa que un qubit puede representar ∣0⟩, ∣1⟩, o cualquier combinación lineal de ambos:
                        ∣ψ⟩=α∣0⟩+β∣1⟩
                        donde α y β son amplitudes complejas tales que ∣α∣ 
                        2
                        +∣β∣ 
                        2
                        =1. Esta propiedad permite que una computadora cuántica procese exponencialmente más información que una clásica.</p>
                    
                   
                    
                    <h3>Algoritmo de Grover: Búsqueda Cuadrática</h3>
                    <ul>
                        <li>Reconocimiento de patrones (voz, rostro, huellas).</li>
                        <li>Minado de datos.</li>
                        <li>Optimización en aprendizaje automático.</li>
                    </ul>
                                        
                    <div class="nav-buttons">
                        <a href="#quantum-processor" class="nav-btn">Innovación Anterior</a>
                        <a href="#home" class="nav-btn">Volver al Inicio</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN TECNOLOGÍAS EMERGENTES -->
        <section id="emerging" class="section">
            <div class="container">
                <h2 class="section-title">Tecnologías Emergentes</h2>
                
                <!-- Computación Fotónica -->
                <div id="photonic-computing" class="innovation-detail">
                    <h2>Computación Fotónica: Velocidad de la Luz en Procesamiento</h2>
                    
                    
                    
                    <p>La computación fotónica utiliza fotones en lugar de electrones para procesar información, permitiendo velocidades miles de veces superiores a los sistemas electrónicos convencionales con consumo energético mínimo.</p>
                    
                    <h3>Tecnología Disruptiva</h3>
                    <p>Basada en interferómetros ópticos y moduladores de silicio, los procesadores fotónicos pueden realizar operaciones matriciales complejas en paralelo, ideal para IA y procesamiento de señales.</p>
                    
                   
#!/usr/bin/env python3
"""Replace Hindi (lang-hi) with Spanish (lang-es) in index.html"""
import re
from pathlib import Path

TRANSLATIONS = {
    "Moksha Walks": "Moksha Walks",
    "About": "Nosotros",
    "Walks": "Caminatas",
    "Pricing": "Precios",
    "Boat": "Barco",
    "Book Now": "Reservar",
    "Est. in the Eternal City": "Fundada en la Ciudad Eterna",
    "Walk Through Time.<em>Experience Moksha.</em>": "Camina en el Tiempo.<em>Vive el Moksha.</em>",
    "Sacred, Cultural & Historical Journeys in the Heart of Kashi": "Viajes sagrados, culturales e históricos en el corazón de Kashi",
    "Explore Walks": "Explorar caminatas",
    "Book a Tour": "Reservar un tour",
    "Walks booked this week": "Caminatas reservadas esta semana",
    "Scroll": "Desplazar",
    "Happy Travelers": "Viajeros felices",
    "Sacred Routes": "Rutas sagradas",
    "5-Star Reviews": "Reseñas de 5 estrellas",
    "Years of Experience": "Años de experiencia",
    "Our Story": "Nuestra historia",
    "Not Just Tours —<br><em>Sacred Journeys</em>": "No solo tours —<br><em>viajes sagrados</em>",
    "In the labyrinthine alleys of Kashi, where time stands still and incense mingles with the rising sun, Moksha Walks invites you to take a deeper step.": "En los laberínticos callejones de Kashi, donde el tiempo se detiene y el incienso se mezcla con el sol naciente, Moksha Walks te invita a dar un paso más profundo.",
    "We are spiritual, cultural, and historical journeys into the soul of Varanasi — seamlessly blending devotion with insight, and curiosity with depth.": "Somos viajes espirituales, culturales e históricos al alma de Varanasi — uniendo devoción e insight, curiosidad y profundidad.",
    "From the chants of dawn to the fires of liberation, from hidden temples to the layered stories of empires, saints, and pilgrims — experience Varanasi not as a destination, but as a doorway to the eternal.": "Desde los cánticos del alba hasta los fuegos de la liberación, desde templos ocultos hasta las historias de imperios, santos y peregrinos — vive Varanasi no como un destino, sino como una puerta a lo eterno.",
    "Local Spiritual Guide · Storyteller · History Teacher": "Guía espiritual local · Narrador · Profesor de historia",
    "Born in the lanes of Kashi, he walks beside you through ghats and galis where history, devotion, and living wisdom meet — so every step feels less like a tour and more like a sacred conversation with the eternal city.": "Nacido en los callejones de Kashi, camina a tu lado por ghats y callejones donde se encuentran historia, devoción y sabiduría viva — cada paso se siente menos un tour y más una conversación sagrada con la ciudad eterna.",
    "Experiences": "Experiencias",
    "Choose Your <em>Sacred Path</em>": "Elige tu <em>camino sagrado</em>",
    "Each walk is a portal into ancient wisdom, untold stories, and the living pulse of India's most mystical city. Click any card to learn more.": "Cada caminata es un portal a la sabiduría antigua, historias no contadas y el pulso vivo de la ciudad más mística de la India. Haz clic en una tarjeta para saber más.",
    "Morning · 5:30 AM": "Mañana · 5:30",
    "Waking the Gods: A Morning Pilgrimage": "Despertar a los dioses: un peregrinaje matutino",
    "Hours": "Horas",
    "person": "persona",
    "Begin at Assi Ghat as the horizon glows — witness Subah-e-Banaras, Vedic chants, sacred bathing, a mystic's 17th-century home, and Varanasi's oldest Shiva temple.": "Comienza en Assi Ghat cuando el horizonte brilla — presencia Subah-e-Banaras, cánticos védicos, baño sagrado, la casa del siglo XVII de un místico y el templo de Shiva más antiguo de Varanasi.",
    "View Details →": "Ver detalles →",
    "Life & Death": "Vida y muerte",
    "From Ashes to Eternity": "De las cenizas a la eternidad",
    "Sacred Feminine": "Sagrado femenino",
    "Trail of the Goddess": "El sendero de la diosa",
    "Old City · Afternoon": "Ciudad antigua · Tarde",
    "The Great Labyrinth of Central Kashi": "El gran laberinto del Kashi central",
    "Off the Beaten Path": "Fuera de lo común",
    "Off the Trail Banaras": "Banaras fuera de ruta",
    "Fully Custom": "Totalmente personalizado",
    "Banaras, Your Way": "Banaras a tu manera",
    "Tailored for You": "Hecho para ti",
    "Looking for a full day? We offer combined morning + evening walk packages.": "¿Buscas un día completo? Ofrecemos paquetes de caminata matutina + vespertina.",
    "Full Day Heritage Tour · 8–9 Hours · ₹3,500": "Tour patrimonial de día completo · 8–9 h · ₹3,500",
    "Book This Walk": "Reservar esta caminata",
    "Close": "Cerrar",
    "Transparent Pricing": "Precios transparentes",
    "Simple, <em>Honest Prices</em>": "Precios <em>sencillos y honestos</em>",
    "No hidden fees. No surprises. Just honest prices for extraordinary experiences in the world's oldest living city.": "Sin cargos ocultos. Sin sorpresas. Solo precios honestos para experiencias extraordinarias en la ciudad viva más antigua del mundo.",
    "Single Walk": "Caminata individual",
    "per person": "por persona",
    "Any one signature walk": "Cualquier caminata emblemática",
    "Expert local guide": "Guía local experto",
    "4–5 hours experience": "Experiencia de 4–5 horas",
    "Small group (max 8)": "Grupo pequeño (máx. 8)",
    "English & Hindi narration": "Narración en inglés y español",
    "Book Walk": "Reservar caminata",
    "Most Popular": "Más popular",
    "Full Day Heritage": "Patrimonio día completo",
    "Morning + Evening walk combo": "Combo caminata mañana + tarde",
    "8–9 hours total journey": "Viaje total de 8–9 horas",
    "Private guide experience": "Experiencia con guía privado",
    "Ārati ritual included": "Ritual de Ārati incluido",
    "Ganga boat ride included": "Paseo en barca por el Ganga incluido",
    "Complimentary chai & snacks": "Chai y snacks de cortesía",
    "Book Full Day": "Reservar día completo",
    "Custom Journey": "Viaje personalizado",
    "Fully tailored itinerary": "Itinerario totalmente a medida",
    "Your pace, your interests": "Tu ritmo, tus intereses",
    "Private experience": "Experiencia privada",
    "Flexible timing": "Horarios flexibles",
    "Special occasions welcome": "Ocasiones especiales bienvenidas",
    "Enquire Now": "Consultar ahora",
    "* Group discounts available for 6+ people · Children under 10 free · Ārati experience ₹1,200/person add-on · Ganga boat tour ₹2,000/group (2–5 people)": "* Descuentos de grupo para 6+ personas · Niños menores de 10 gratis · Experiencia Ārati ₹1,200/persona extra · Tour en barca ₹2,000/grupo (2–5 personas)",
    "Special Offering": "Oferta especial",
    "Ārati — <em>The Flame of Devotion</em>": "Ārati — <em>la llama de la devoción</em>",
    "Step beyond the spectacle and into the heart of Hindu devotion. Witness and participate in Ārati — the traditional ritual of light — in an intimate, private setting inside a traditional Varanasi home.": "Ve más allá del espectáculo y entra en el corazón de la devoción hindú. Presencia y participa en el Ārati — el ritual tradicional de la luz — en un entorno íntimo y privado en una casa tradicional de Varanasi.",
    "You will learn the symbolism of Ārati, the structure of a home altar, the pantheon of Hindu deities, and the intimate rhythm of devotion as it lives within a family.": "Aprenderás el simbolismo del Ārati, la estructura de un altar doméstico, el panteón de deidades hindúes y el ritmo íntimo de la devoción en una familia.",
    "Request This Experience": "Solicitar esta experiencia",
    "Why Moksha Walks": "Por qué Moksha Walks",
    "Walking With <em>Depth & Care</em>": "Caminar con <em>profundidad y cuidado</em>",
    "Authentic Local Guides": "Guías locales auténticos",
    "Led by Shubham Chatterjee — a local spiritual guide, storyteller, and history teacher deeply rooted in Kashi's tradition.": "Dirigido por Shubham Chatterjee — guía espiritual local, narrador y profesor de historia arraigado en la tradición de Kashi.",
    "Small Group Experiences": "Experiencias en grupos pequeños",
    "Intimate groups that allow genuine connection with the city's soul — not crowds, but quiet communion.": "Grupos íntimos que permiten una conexión genuina con el alma de la ciudad — no multitudes, sino comunión tranquila.",
    "Deep Cultural Storytelling": "Narración cultural profunda",
    "Every alley has a story. Every temple holds a myth. Walk through living history told by someone who has grown up inside it.": "Cada callejón tiene una historia. Cada templo guarda un mito. Camina por la historia viva contada por quien creció en ella.",
    "Safe & Well-Organised": "Seguro y bien organizado",
    "Thoughtfully curated routes, reliable timing, and a guide who knows the city like the lines of his own palm.": "Rutas cuidadosamente diseñadas, horarios fiables y un guía que conoce la ciudad como las líneas de su palma.",
    "Questions": "Preguntas",
    "Frequently Asked <em>Questions</em>": "Preguntas <em>frecuentes</em>",
    "What is the best time to visit Varanasi for walks?": "¿Cuál es la mejor época para visitar Varanasi y hacer caminatas?",
    "October to March is ideal — the weather is pleasant and cool. Morning walks from 5:30 AM are magical year-round.": "De octubre a marzo es ideal — el clima es agradable y fresco. Las caminatas matutinas desde las 5:30 son mágicas todo el año.",
    "What should I wear for the walks?": "¿Qué debo llevar para las caminatas?",
    "Comfortable, modest clothing is recommended out of respect for the sacred spaces. Cover shoulders and knees. Flat, comfortable shoes are a must.": "Se recomienda ropa cómoda y modesta por respeto a los espacios sagrados. Cubre hombros y rodillas. Calzado plano y cómodo es imprescindible.",
    "How big are the groups?": "¿Qué tamaño tienen los grupos?",
    "We keep groups intentionally small — maximum 8 people per walk. This ensures a personal, intimate experience.": "Mantenemos los grupos pequeños a propósito — máximo 8 personas por caminata. Así la experiencia es personal e íntima.",
    "Are the walks available in Hindi?": "¿Las caminatas están disponibles en español?",
    "Yes! All walks are available in both English and Hindi. Just mention it when booking.": "¡Sí! Todas las caminatas están disponibles en inglés y español. Menciónalo al reservar.",
    "Can I join if I'm not religious?": "¿Puedo unirme si no soy religioso?",
    "Absolutely. Our walks welcome everyone — devotees, history lovers, curious travellers, photographers, and sceptics alike.": "Por supuesto. Nuestras caminatas acogen a todos — devotos, amantes de la historia, viajeros curiosos, fotógrafos y escépticos.",
    "What payment methods do you accept?": "¿Qué métodos de pago aceptan?",
    "We accept UPI, bank transfer, credit/debit cards via Razorpay, and cash. A 50% advance is required at the time of booking.": "Aceptamos UPI, transferencia bancaria, tarjetas vía Razorpay y efectivo. Se requiere un 50% de anticipo al reservar.",
    "What is the cancellation policy?": "¿Cuál es la política de cancelación?",
    "Cancellations made 48+ hours before the walk receive a full refund. Within 48 hours are non-refundable, but we can reschedule.": "Cancelaciones con 48+ horas de antelación: reembolso completo. Dentro de 48 h no son reembolsables, pero podemos reprogramar.",
    "Is Manikarnika Ghat included in any walk?": "¿Manikarnika Ghat está incluido en alguna caminata?",
    "Yes — the \"From Ashes to Eternity\" walk includes a respectful, guided visit near Manikarnika Ghat. Photography is not permitted at the cremation area.": "Sí — la caminata \"De las cenizas a la eternidad\" incluye una visita guiada respetuosa cerca de Manikarnika Ghat. No se permite fotografiar en la zona de cremación.",
    "Plan Your Visit": "Planifica tu visita",
    "Check <em>Availability</em>": "Consultar <em>disponibilidad</em>",
    "Available": "Disponible",
    "Limited Spots": "Plazas limitadas",
    "Fully Booked": "Completo",
    "Today": "Hoy",
    "Visual Journey": "Viaje visual",
    "A Glimpse of <em>Kashi</em>": "Una mirada a <em>Kashi</em>",
    "Follow us on Instagram · Daily Stories from Kashi": "Síguenos en Instagram · Historias diarias desde Kashi",
    "Follow on Instagram": "Seguir en Instagram",
    "Traveler Stories": "Historias de viajeros",
    "What Seekers <em>Say</em>": "Lo que dicen los <em>buscadores</em>",
    "Google Reviews": "Reseñas de Google",
    "Verified <em>Guest Reviews</em>": "Reseñas <em>verificadas de huéspedes</em>",
    "reviews": "reseñas",
    "on Google": "en Google",
    "weeks ago": "semanas",
    "month ago": "mes",
    "View all 248 reviews on Google →": "Ver las 248 reseñas en Google →",
    "On The River": "En el río",
    "Ganga Boat <em>Tours</em>": "Tours en barca por el <em>Ganga</em>",
    "Experience Varanasi from her most sacred vantage point — the river. Watch the city awaken with golden light, or drift as oil lamps flicker across the waters during Ganga Ārati.": "Vive Varanasi desde su punto más sagrado — el río. Mira despertar la ciudad con luz dorada, o flota mientras las lámparas de aceite brillan en el Ganga Ārati.",
    "Morning Tour": "Tour matutino",
    "Dawn on the Ganga": "Amanecer en el Ganga",
    "Evening Tour": "Tour vespertino",
    "Ārati Spectacle": "Espectáculo de Ārati",
    "group of 2–5 · ~1.5–2 hrs": "grupo de 2–5 · ~1,5–2 h",
    "Request a Boat Tour": "Solicitar tour en barca",
    "Begin Your Journey": "Comienza tu viaje",
    "Book Your<br><em>Sacred Walk</em>": "Reserva tu<br><em>caminata sagrada</em>",
    "Fill the form and we will personally reach out to craft an experience that speaks to your heart.": "Completa el formulario y te contactaremos personalmente para crear una experiencia que hable a tu corazón.",
    "Small, intimate group experiences": "Experiencias en grupos pequeños e íntimos",
    "Flexible timings upon request": "Horarios flexibles bajo petición",
    "Custom itineraries available": "Itinerarios personalizados disponibles",
    "Guided by a local heritage expert": "Guiado por un experto local en patrimonio",
    "Gentle, respectful approach to sacred spaces": "Enfoque respetuoso y delicado hacia espacios sagrados",
    "All walks available in English & Hindi": "Todas las caminatas en inglés y español",
    "Reserve Your Walk": "Reserva tu caminata",
    "Your Name": "Tu nombre",
    "Email Address": "Correo electrónico",
    "Preferred Date": "Fecha preferida",
    "Number of Guests": "Número de invitados",
    "Choose Your Walk": "Elige tu caminata",
    "Select an experience...": "Selecciona una experiencia...",
    "Anything you'd like us to know?": "¿Algo que debamos saber?",
    "Send My Enquiry ✦": "Enviar consulta ✦",
    "Secure payment via": "Pago seguro vía",
    "Find Us": "Encuéntranos",
    "Come to <em>Kashi</em>": "Ven a <em>Kashi</em>",
    "Varanasi doesn't wait — but we will.": "Varanasi no espera — pero nosotros sí.",
    "Location": "Ubicación",
    "Email": "Correo",
    "WhatsApp / Phone": "WhatsApp / Teléfono",
    "Walk Hours": "Horario de caminatas",
    "Morning walks start 5:30 AM · Evening walks by dusk": "Caminatas matutinas desde las 5:30 · Vespertinas al atardecer",
    "\"In the city where the dead find liberation and the living find meaning, we walk — not to see, but to feel.\"": "\"En la ciudad donde los muertos encuentran liberación y los vivos encuentran sentido, caminamos — no para ver, sino para sentir.\"",
    "Our Walks": "Nuestras caminatas",
    "Morning Pilgrimage": "Peregrinaje matutino",
    "Ashes to Eternity": "De las cenizas a la eternidad",
    "The Great Labyrinth": "El gran laberinto",
    "Off the Trail": "Fuera de ruta",
    "Ganga Boat Tour": "Tour en barca por el Ganga",
    "Sacred Offerings": "Ofertas sagradas",
    "Experience": "Experiencia",
    "Check Availability": "Consultar disponibilidad",
    "Contact Us": "Contáctanos",
}

def main():
    path = Path("/Applications/XAMPP/xamppfiles/htdocs/moksha_walks/index.html")
    text = path.read_text(encoding="utf-8")

    # CSS
    text = text.replace(".lang-hi,.lang-it", ".lang-es,.lang-it")
    text = text.replace("span.lang-hi,span.lang-it", "span.lang-es,span.lang-it")
    text = re.sub(r"/\* Hindi \*/.*?/\* Italian \*/", "/* Spanish */\n        body.spanish .lang-en{display:none;}\n        body.spanish .lang-es{display:block;}\n        body.spanish span.lang-en{display:none;}\n        body.spanish span.lang-hi{display:inline;}\n        /* Italian */", text, flags=re.DOTALL)
    # Fix the mistaken span.lang-hi in CSS block
    text = text.replace("body.spanish span.lang-hi{display:inline;}", "body.spanish span.lang-es{display:inline;}")

    # Remove old hindi css lines if still present
    text = re.sub(r"\s*body\.hindi[^\n]*\n", "", text)

    # Buttons
    text = text.replace('data-lang="hi"', 'data-lang="es"')
    text = text.replace("setLanguage('hi')", "setLanguage('es')")
    text = text.replace(">हि<", ">ES<")
    text = text.replace('class="lang-hi"', 'class="lang-es"')

    # JS
    text = text.replace("body.classList.remove('hindi', 'italiano')", "body.classList.remove('spanish', 'italiano')")
    text = text.replace("const hiEls = document.querySelectorAll('.lang-hi')", "const esEls = document.querySelectorAll('.lang-es')")
    text = text.replace("if (lang === 'hi')", "if (lang === 'es')")
    text = text.replace("body.classList.add('hindi')", "body.classList.add('spanish')")
    text = text.replace('data-lang="hi"]', 'data-lang="es"]')
    text = text.replace("hiEls.forEach", "esEls.forEach")
    text = text.replace("// LANGUAGE TOGGLE — 3 languages", "// LANGUAGE TOGGLE — EN / ES / IT")

    # Replace Hindi content with Spanish using EN sibling
    def replace_hi_block(m):
        attrs_en, en_content, hi_attrs, _hi_content = m.groups()
        key = re.sub(r"\s+", " ", en_content.strip())
        es = TRANSLATIONS.get(key)
        if es is None:
            # fallback: use Italian sibling if exists in file - skip, warn
            es = f"[ES:{key[:40]}...]" if len(key) > 40 else f"[ES:{key}]"
            print("MISSING:", key[:80])
        return f'<span class="lang-en"{attrs_en}>{en_content}</span>\n                            <span class="lang-es"{hi_attrs}>{es}</span>'

    pattern = re.compile(
        r'<span class="lang-en"([^>]*)>(.*?)</span>\s*<span class="lang-hi"([^>]*)>.*?</span>',
        re.DOTALL,
    )
    text, n = pattern.subn(replace_hi_block, text)
    print(f"Replaced {n} en-hi pairs")

    # Any remaining lang-hi
    if "lang-hi" in text:
        print("WARNING: lang-hi still present", text.count("lang-hi"))

    path.write_text(text, encoding="utf-8")
    print("Done:", path)

if __name__ == "__main__":
    main()

PYEOF
python3 /Applications/XAMPP/xamppfiles/htdocs/moksha_walks/_hi_to_es.py
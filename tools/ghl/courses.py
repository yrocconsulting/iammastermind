#!/usr/bin/env python3
"""Create the membership courses in GHL (Memberships > Courses) via the course import API.

Each course is created once: created course IDs are recorded in
tools/ghl/courses_created.json and skipped on later runs, because the import API
always creates a new course. Lessons are added later in GHL (recordings).
Run: python3 tools/ghl/courses.py [--dry-run]
"""
import json, os, sys, urllib.request, urllib.error

LOC = "kbrBFckLArjXDxIu6Hnl"
API = "https://services.leadconnectorhq.com/courses/courses-exporter/public/import"
HERE = os.path.dirname(os.path.abspath(__file__))
LOG = os.path.join(HERE, "courses_created.json")
CDN1 = "https://res.cloudinary.com/dkvltwyfh/image/upload/f_auto,q_auto/"
INSTRUCTOR = {"name": "Abraham Carranza", "description": "Founder of I AM Mastermind. Entrepreneur, coach and speaker."}
INSTRUCTOR_ES = {"name": "Abraham Carranza", "description": "Fundador de I AM Mastermind. Emprendedor, coach y conferencista."}


def welcome_en(program, cadence):
    return ("<p>Welcome to %s.</p><p><strong>Live sessions:</strong> %s Join live whenever you can; "
            "every session is recorded and added to <em>Session Recordings</em>.</p>"
            "<p><strong>Your Zoom link</strong> is sent to your email before your first session.</p>"
            "<p>Questions? Reply to any of our emails or write to support@iammastermind.com.</p>" % (program, cadence))


def welcome_es(program, cadence):
    return ("<p>Bienvenido a %s.</p><p><strong>Sesiones en vivo:</strong> %s Únete en vivo siempre que puedas; "
            "cada sesión se graba y se agrega a <em>Grabaciones de las Sesiones</em>.</p>"
            "<p><strong>Tu enlace de Zoom</strong> se envía a tu correo antes de tu primera sesión.</p>"
            "<p>¿Preguntas? Responde a cualquiera de nuestros correos o escribe a support@iammastermind.com.</p>" % (program, cadence))


def course(title, desc, image, instructor, start, lesson_title, lesson_html, recordings, visibility="published"):
    return {
        "title": title, "description": desc, "imageUrl": image, "instructorDetails": instructor,
        "categories": [
            {"title": start, "visibility": visibility, "posts": [
                {"title": lesson_title, "contentType": "video", "visibility": visibility, "description": lesson_html}]},
            {"title": recordings, "visibility": visibility, "posts": []},
        ],
    }


COURSES = {
    # Already created by hand on 2026-12-03 (kept here for the record).
    "scaling-for-life": None,
    "escalando-en-la-vida": course(
        "Escalando en la Vida",
        "Dedica una hora al día con emprendedores decididos, aprendiendo a pensar en grande, actuar con claridad y construir la vida que realmente deseas. Escalando en la Vida te da las herramientas, la mentalidad y el apoyo para crecer rápido y mantener el enfoque.",
        CDN1 + "v1779772542/scalig_for_life_gxntnl.jpg", INSTRUCTOR_ES,
        "Empieza Aquí", "Bienvenida: cómo funcionan tus sesiones diarias en vivo",
        welcome_es("Escalando en la Vida", "de lunes a viernes a las 6 AM."), "Grabaciones de las Sesiones"),
    "business-matrix": course(
        "Business Matrix",
        "Business Matrix is a strategic growth program designed to help entrepreneurs build structure, clarity and momentum in their business. It's where vision meets execution, so you can scale with purpose and lead with confidence.",
        CDN1 + "v1779772541/business_matrix_vesbsg.jpg", INSTRUCTOR,
        "Start Here", "Welcome: how Business Matrix works",
        welcome_en("Business Matrix", "the schedule is in your welcome email."), "Session Recordings"),
    "matriz-de-negocios": course(
        "Matriz de Negocios",
        "Matriz de Negocios es un programa estratégico de crecimiento creado para ayudar a emprendedores a construir estructura, claridad y movimiento en su negocio. Aquí es donde la visión se convierte en ejecución, para que puedas escalar con propósito y liderar con confianza.",
        CDN1 + "v1779772541/business_matrix_vesbsg.jpg", INSTRUCTOR_ES,
        "Empieza Aquí", "Bienvenida: cómo funciona Matriz de Negocios",
        welcome_es("Matriz de Negocios", "el horario está en tu correo de bienvenida."), "Grabaciones de las Sesiones"),
    "mastery-lifestyle": course(
        "Mastery Lifestyle",
        "Mastery Lifestyle is about living with intention, alignment and personal power. It's a path for those who want more than success: depth, clarity and mastery over how they think, move, lead and live. This program supports you in designing a life that reflects who you truly are, inside and out.",
        CDN1 + "v1779772541/mastery_lifestyle_ckjvmr.jpg", INSTRUCTOR,
        "Start Here", "Welcome: how Mastery Lifestyle works",
        welcome_en("Mastery Lifestyle", "the schedule is in your welcome email."), "Session Recordings"),
    # Drafts on the old platform: created unpublished.
    "inner-circle": course(
        "Inner Circle",
        "Private, application-only mentorship. A six-month 1-on-1 experience for leaders ready to fully align who they are with what they are here to build: Inner Guidance to Divinity and Business Matrix Inner Circle.",
        CDN1 + "v1779772541/inner_circle_teybzl.jpg", INSTRUCTOR,
        "Start Here", "Welcome to your mentorship",
        "<p>Welcome to the Inner Circle.</p><p>Your private sessions with Abraham are scheduled with you directly. Session notes and recordings are added to <em>Session Recordings</em>.</p><p>Questions? Write to support@iammastermind.com.</p>",
        "Session Recordings", visibility="draft"),
    "circulo-interior": course(
        "Círculo Interior",
        "Mentoría privada por aplicación. Una experiencia 1 a 1 de seis meses para líderes listos para alinear completamente quiénes son con lo que están aquí para construir: Inner Guidance to Divinity y Business Matrix Inner Circle.",
        CDN1 + "v1779772541/inner_circle_teybzl.jpg", INSTRUCTOR_ES,
        "Empieza Aquí", "Bienvenida a tu mentoría",
        "<p>Bienvenido al Círculo Interior.</p><p>Tus sesiones privadas con Abraham se agendan directamente contigo. Las notas y grabaciones se agregan a <em>Grabaciones de las Sesiones</em>.</p><p>¿Preguntas? Escribe a support@iammastermind.com.</p>",
        "Grabaciones de las Sesiones", visibility="draft"),
}


def main():
    dry = "--dry-run" in sys.argv
    done = json.load(open(LOG)) if os.path.exists(LOG) else {}
    for key, c in COURSES.items():
        if c is None or key in done:
            print("skip   ", key, "(already created)")
            continue
        if dry:
            print("would create", key); continue
        req = urllib.request.Request(API, method="POST", data=json.dumps({"locationId": LOC, "products": [c]}).encode(),
                                     headers={"Version": "2021-07-28", "Content-Type": "application/json", "Accept": "application/json",
                                              "Authorization": "Bearer placeholder",  # replaced by the session proxy
                                              "User-Agent": "iam-ghl-setup/1.0"})
        try:
            with urllib.request.urlopen(req, timeout=90) as r:
                res = json.loads(r.read())
        except urllib.error.HTTPError as e:
            print("FAILED ", key, e.code, e.read()[:300]); continue
        p = (res.get("processingCourses") or [{}])[0]
        done[key] = {"id": p.get("id"), "title": p.get("title"), "url": p.get("url")}
        json.dump(done, open(LOG, "w"), indent=1, ensure_ascii=False)
        print("created", key, p.get("id"))


if __name__ == "__main__":
    main()

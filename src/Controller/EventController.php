<?php

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventType;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/event')]
class EventController extends AbstractController
{


    #[Route('/', name: 'app_event')]
    public function listEvents(EventRepository $er): Response
    {
        $listEvents = $er->findAll();
        return $this->render('event/listEvents.html.twig',
            ['listeE'=>$listEvents]);
    }

    #[Route('/new', name: 'app_new')]
    public function new(Request $request, EntityManagerInterface $em){
        $event = new Event();
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->persist($event);
            $em->flush();
            return $this->redirectToRoute('app_event');
        }
        return $this->render('event/new.html.twig.html',
            ['formE' => $form->createView()]);
    }

    #[Route('/{id}', name: 'event_delete', requirements: ['id'=>'\d+'])]
    public function delete(EntityManagerInterface $em, EventRepository $er, int $id){
        $event = $er->find($id);
        $em->remove($event);
        $em->flush();
        return $this->redirectToRoute('app_event');
    }

    #[Route('/{id}/edit', name: 'event_update')]
    public function edit(Request $request, EntityManagerInterface $em, EventRepository $er, int $id){
        $event = $er->find($id);
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if($form->isSubmitted()){
            $em->persist($event);
            $em->flush();
            return $this->redirectToRoute('app_event');
        }

        return $this->render('event/edit.html.twig.html',
        ['formE' => $form->createView()]);
    }

    #[Route('/search', name: 'searchE')]
    public function searchEvent(Request $r, EntityManagerInterface $em){
        $nom = $r->request->get('eventName');
        $q = $em->createQuery('SELECT e FROM App\Entity\Event e where e.nom = :n');
        $q->setParameter('n', $nom);
        $events = $q->getResult();
        return $this->render('event/searchEvent.html.twig', ["listeE" =>$events]);
    }

    #[Route('/client/{id}', name: 'events_by_client')]
    public function eventsByClient(int $id, EventRepository $eventRepository): Response
    {
        $events = $eventRepository->findEventsByClientId($id);

        return $this->render('event/events_by_client.html.twig', ['events' => $events]);
    }



}

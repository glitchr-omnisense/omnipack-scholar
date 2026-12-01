<?php

namespace Base\Scholar\Controller\Admin\Publication;

use Base\Scholar\Entity\Publication;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * A publication found by the sync approved or rejected: said, then back where the button was (the dashboard's widget, or the list).
 */
trait DecidesPublication
{
    private function decide(Request $request, string $entityId, bool $approve): Response
    {
        /** @var Publication $publication */
        $publication = $this->findEntity($entityId);
        $approve ? $publication->approve() : $publication->reject();
        $this->unitOfWork()->flush();
        $this->addFlash('success', $this->translator->trans($approve ? 'admin.publication.flash.approved' : 'admin.publication.flash.rejected', ['title' => mb_strimwidth((string) $publication->getTitle(), 0, 80, '…')], 'scholar'));

        // Back where the button was: the dashboard's widget, or the list.
        $back = (string) $request->headers->get('referer');
        if ('' !== $back && parse_url($back, \PHP_URL_HOST) === $request->getHost()) {
            return $this->redirect($back);
        }

        return $this->redirectToIndex();
    }
}

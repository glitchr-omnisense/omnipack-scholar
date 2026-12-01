<?php

namespace Base\Scholar\Controller\Admin\Scholar;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Scholar\Controller\Admin\Crud\Scholar\ScholarCrudController;
use Base\Scholar\Entity\Scholar;
use Base\Scholar\Service\Synchronizer;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Translation\TranslatorInterface;

/** The scholar's sources read now, as scholar:sync does each week. */
#[CrudAction('/{entityId}/sync', crud: ScholarCrudController::class)]
final class Sync extends AbstractCrudAction
{
    public function __construct(private readonly Synchronizer $synchronizer, private readonly TranslatorInterface $translator)
    {
    }

    public function __invoke(string $entityId): Response
    {
        /** @var Scholar $scholar */
        $scholar = $this->findEntity($entityId);
        $summary = $this->synchronizer->sync($scholar);
        foreach ($summary->errors as $error) {
            $this->addFlash('danger', $error);
        }
        foreach ($summary->incomplete as $source => $why) {
            $this->addFlash('warning', $this->translator->trans('admin.sync.incomplete', ['source' => $source, 'why' => mb_strimwidth($why, 0, 160, '…')], 'scholar'));
        }
        $this->addFlash('success', $this->translator->trans('admin.sync.done', $summary->toArray(), 'scholar'));

        return $this->redirectToIndex();
    }
}

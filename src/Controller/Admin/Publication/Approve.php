<?php

namespace Base\Scholar\Controller\Admin\Publication;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Scholar\Controller\Admin\Crud\Scholar\PublicationCrudController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Translation\TranslatorInterface;

#[CrudAction('/{entityId}/approve', crud: PublicationCrudController::class)]
final class Approve extends AbstractCrudAction
{
    use DecidesPublication;

    public function __construct(private readonly TranslatorInterface $translator)
    {
    }

    public function __invoke(Request $request, string $entityId): Response
    {
        return $this->decide($request, $entityId, true);
    }
}

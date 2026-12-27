<?php

namespace App\Command;


use App\Entity\Document;
use App\Enum\DocumentSourceType;
use App\Message\ProcessDocumentMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(
    name: 'app:test-ingest',
    description: 'Create a sample Document and dispatch ProcessDocumentMessage to async queue',
)]
final class TestIngestCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MessageBusInterface $messageBus,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $sampleText = <<<'TEXT'
            Priority ticket SLA-104 guarantees first response within 2 business hours for Enterprise customers.      
            Standard support tickets receive a first response within 1 business day during regional office hours.    
            All commercial quotes above $10,000 require manager approval before sending to the customer.             
            Internal policy documents are indexed into PostgreSQL using pgvector embeddings and tsvector keyword     
            search.
            TEXT;

        $document = new Document(
            title: 'Sample Support & Quote Policy',
            sourceType: DocumentSourceType::Markdown,
            category: 'support',
        );

        $this->entityManager->persist($document);
        $this->entityManager->flush();

        $this->messageBus->dispatch(new ProcessDocumentMessage(
            documentId: (int) $document->getId(),
            rawText: $sampleText,
        ));

        $output->writeln(sprintf(
            'Dispatched ProcessDocumentMessage for Document #%d',
            $document->getId(),
        ));

        return Command::SUCCESS;
    }
}


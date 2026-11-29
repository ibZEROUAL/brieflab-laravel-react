<?php

return [
    'chunking' => [
        'size' => (int) env('RAG_CHUNK_SIZE', 500),
        'overlap' => (int) env('RAG_CHUNK_OVERLAP', 80),
    ],

    'retrieval' => [
        'top_k' => (int) env('RAG_TOP_K', 5),
        'similarity_threshold' => (float) env('RAG_SIMILARITY_THRESHOLD', 0.7
        ),
    ],
];
